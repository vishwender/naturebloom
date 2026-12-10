<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();

            $table->string('customer_name');
            $table->string('email')->nullable();
            $table->string('phone', 20);

            $table->text('address_line1');
            $table->text('address_line2')->nullable();

            $table->string('city');
            $table->string('state');
            $table->string('postal_code');

            $table->text('customer_note')->nullable();

            $table->decimal('subtotal', 10, 2);
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            $table->string('payment_method')
                ->default('cod');

            $table->string('payment_status')
                ->default('pending');

            $table->string('status')
                ->default('pending');

            $table->string('razorpay_order_id')
                ->nullable();

            $table->string('razorpay_payment_id')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
