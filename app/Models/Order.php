<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'source', 'delivery_method', 'submission_id', 'public_token',
        'user_id',
        'order_number',

        'customer_name',
        'email',
        'phone',

        'address_line1',
        'address_line2',

        'city',
        'state',
        'postal_code',

        'customer_note',

        'subtotal',
        'delivery_charge',
        'discount',
        'total',

        'payment_method',
        'payment_status',
        'status',

        'razorpay_order_id',
        'razorpay_payment_id',

        'payment_expires_at',
        'stock_restored_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',

        'payment_expires_at' => 'datetime',
        'stock_restored_at' => 'datetime',
    ];

    public function recordEvent(string $event): void
    {
        DB::table('order_histories')->insert(['order_id' => $this->id, 'event' => $event, 'user_id' => auth()->id(), 'created_at' => now()]);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
