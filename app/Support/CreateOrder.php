<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateOrder
{
    /**
     * @param  array<string, mixed>  $details
     * @param  array<array{product_id:int,variant_id:?int,quantity:int,unit_price?:numeric-string|float|int}>  $cart
     */
    public function create(array $details, array $cart): Order
    {
        try {
            return DB::transaction(function () use ($details, $cart): Order {
                $items = [];
                $subtotal = 0;
                $awaiting = $details['payment_method'] === 'whatsapp';
                $enquiryOrder = config('services.quote_only') && $details['payment_method'] === 'manual';
                $gateway = $details['payment_method'] === 'razorpay';
                foreach ($cart as $line) {
                    $product = Product::where('status', true)->lockForUpdate()->find($line['product_id']);
                    $variants = $product?->variants()->where('status', true)->lockForUpdate()->get();
                    $variant = $variants?->firstWhere('id', $line['variant_id'] ?? null);
                    $quantity = (int) $line['quantity'];
                    if (! $product || $quantity < 1 || (! $variant && (! empty($line['variant_id']) || (! $enquiryOrder && $variants->isNotEmpty())))) {
                        throw ValidationException::withMessages(['cart' => 'A product or option is unavailable. Please review your order.']);
                    }
                    $stock = $enquiryOrder ? null : ($variant ?? ($product->manage_stock ? $product : null));
                    if ($stock && $stock->stock_quantity < $quantity) {
                        throw ValidationException::withMessages(['cart' => $product->name.' does not have enough stock.']);
                    }
                    $unitPrice = $details['payment_method'] === 'manual'
                        ? $line['unit_price']
                        : ($variant?->sale_price ?? $variant?->price ?? $product->current_price);
                    $price = (int) round(100 * $unitPrice);
                    $subtotal += $price * $quantity;
                    $items[] = [
                        'product_id' => $product->id,
                        'product_variant_id' => $variant?->id,
                        'product_name' => $product->name,
                        'variant_name' => $variant?->name,
                        'price' => $price / 100,
                        'quantity' => $quantity,
                        'total' => $price * $quantity / 100];
                    if (! $awaiting && $stock) {
                        $stock->decrement('stock_quantity', $quantity);
                    }
                }
                $delivery = $details['delivery_charge'];
                $order = Order::create([...$details,
                    'order_number' => 'NB-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                    'public_token' => (string) Str::uuid(),
                    'subtotal' => $subtotal / 100,
                    'delivery_charge' => $delivery,
                    'total' => $subtotal / 100 + $delivery,
                    'payment_status' => 'pending',
                    'payment_expires_at' => $gateway ? now()->addMinutes(30) : null,
                    'status' => match (true) {
                        $awaiting => 'awaiting_confirmation',
                        $gateway => 'payment_pending',
                        $details['source'] === 'website' => 'pending',
                        default => 'confirmed',
                    }]);
                $order->items()->createMany($items);
                $order->recordEvent('Created: '.$order->status);

                return $order;
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            if (! empty($details['submission_id']) && Order::where('submission_id', $details['submission_id'])->exists()) {
                throw ValidationException::withMessages(['cart' => 'This order was already submitted.']);
            }
            throw $exception;
        }
    }
}
