<?php

namespace App\Models;

use Database\Factories\CartEnquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartEnquiry extends Model
{
    /** @use HasFactory<CartEnquiryFactory> */
    use HasFactory;

    protected $fillable = ['reference', 'customer_name', 'phone', 'items', 'status', 'order_id'];

    protected function casts(): array
    {
        return ['items' => 'array'];
    }

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function canConvert(): bool
    {
        return ! $this->order_id && $this->status !== 'cancelled';
    }
}
