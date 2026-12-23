<?php

namespace App\Support;

use App\Models\CartEnquiry;
use App\Models\Order;

class WhatsApp
{
    public static function chat(?string $message = null): string
    {
        return 'https://wa.me/'.config('services.whatsapp.enquiry_number').'?text='.rawurlencode($message ?? 'Hello Nature Bloom! I would like to know more about your plants and services.');
    }

    public static function cart(CartEnquiry $enquiry): string
    {
        $lines = ['Hello Nature Bloom! Please confirm availability and quote your unit prices for these quantities:', 'Enquiry ID: '.$enquiry->reference];
        if ($enquiry->customer_name) {
            $lines[] = 'Name: '.$enquiry->customer_name;
        }
        if ($enquiry->phone) {
            $lines[] = 'Phone: '.$enquiry->phone;
        }
        foreach ($enquiry->items as $item) {
            $variant = $item['variant_name'] ? ' ('.$item['variant_name'].')' : '';
            $lines[] = "- {$item['name']}{$variant} × {$item['quantity']}";
        }
        $lines[] = '';
        $lines[] = 'Please share the total including delivery. Thank you!';

        return self::chat(implode("\n", $lines));
    }

    public static function order(Order $order): string
    {
        $lines = ['Hello Nature Bloom!', 'I would like to place an order.', 'Order ID: '.$order->order_number, '', 'Order Details:'];
        foreach ($order->items as $index => $item) {
            $name = $item->product_name.($item->variant_name ? ' ('.$item->variant_name.')' : '');
            $lines[] = ($index + 1).". {$name} × {$item->quantity} – ₹{$item->total}";
        }
        $lines[] = 'Subtotal: ₹'.$order->subtotal;
        $lines[] = 'Delivery: ₹'.$order->delivery_charge;
        $lines[] = 'Total: ₹'.$order->total;
        $lines[] = 'Customer Name: '.$order->customer_name;
        $lines[] = 'Mobile: '.$order->phone;
        $lines[] = 'Delivery Method: '.($order->delivery_method === 'pickup' ? 'Nursery Pickup' : 'Home Delivery');
        if ($order->delivery_method !== 'pickup') {
            $lines[] = 'Address: '.implode(', ', array_filter([$order->address_line1, $order->address_line2, $order->city, $order->state, $order->postal_code]));
        }
        if ($order->customer_note) {
            $lines[] = 'Instructions: '.$order->customer_note;
        }
        $lines[] = 'Please confirm product availability, delivery charges and payment details. Thank you!';

        return self::chat(implode("\n", $lines));
    }
}
