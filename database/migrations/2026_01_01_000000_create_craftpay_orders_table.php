<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('craftpay_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->string('payment_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->char('currency', 3)->default('PLN');
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            $table->string('notify_url');
            $table->string('return_url');
            $table->string('description');
            $table->string('driver')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('craftpay_orders');
    }
};
