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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');

            $table->string('slug')->unique();

            $table->string('sku')->nullable()->unique();

            $table->text('short_description')->nullable();

            $table->longText('description')->nullable();

            $table->decimal('price', 10, 2);

            $table->decimal('sale_price', 10, 2)
                ->nullable();

            $table->unsignedInteger('stock_quantity')
                ->default(0);

            $table->boolean('manage_stock')
                ->default(true);

            $table->boolean('featured')
                ->default(false);

            $table->boolean('best_seller')
                ->default(false);

            $table->boolean('new_arrival')
                ->default(false);

            $table->boolean('status')
                ->default(true);

            /*
    |--------------------------------------------------------------------------
    | Plant-specific fields
    |--------------------------------------------------------------------------
    */

            $table->string('plant_type')
                ->nullable();

            $table->string('sunlight')
                ->nullable();

            $table->string('watering')
                ->nullable();

            $table->string('difficulty')
                ->nullable();

            $table->boolean('pet_friendly')
                ->nullable();

            $table->string('plant_height')
                ->nullable();

            /*
    |--------------------------------------------------------------------------
    | SEO
    |--------------------------------------------------------------------------
    */

            $table->string('meta_title')
                ->nullable();

            $table->text('meta_description')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
