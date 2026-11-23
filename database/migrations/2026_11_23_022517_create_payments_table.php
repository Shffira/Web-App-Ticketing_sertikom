<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $t) {
        $t->id();
        $t->morphs('payable');                       // Order atau SchoolProposal
        $t->string('midtrans_order_id')->unique();
        $t->string('snap_token')->nullable();
        $t->unsignedBigInteger('gross_amount');
        $t->string('status')->default('pending');    // pending|settlement|failed|expired
        $t->string('payment_type')->nullable();
        $t->timestamp('paid_at')->nullable();
        $t->json('payload')->nullable();
        $t->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
