<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('midtrans_order_id', 60)->unique();
            $table->text('snap_token')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('payment_type', 50)->nullable();
            $table->unsignedBigInteger('gross_amount');
            $table->string('transaction_status', 30)->default('pending')->index();
            $table->string('fraud_status', 30)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
