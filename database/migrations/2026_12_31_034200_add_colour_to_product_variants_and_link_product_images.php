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
        Schema::table('product_variants', function (Blueprint $table): void {
            $table->string('colour', 7)->nullable();
        });
        Schema::table('product_images', function (Blueprint $table): void {
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('product_variant_id');
        });
        Schema::table('product_variants', function (Blueprint $table): void {
            $table->dropColumn('colour');
        });
    }
};
