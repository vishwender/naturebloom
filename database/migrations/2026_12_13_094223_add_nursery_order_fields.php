<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('source', 24)->default('website')->index();
            $table->string('delivery_method', 24)->default('delivery');
            $table->uuid('submission_id')->nullable()->unique();
            $table->index(['status', 'created_at']);
        });
        Schema::create('order_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event');
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_histories');
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['source']);
            $table->dropUnique(['submission_id']);
            $table->dropColumn(['source', 'delivery_method', 'submission_id']);
        });
    }
};
