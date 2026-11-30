<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_application_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('order_code', 30)->unique();
            $table->string('type', 20)->default('ticket'); // ticket | school
            $table->date('visit_date');
            $table->unsignedBigInteger('total_amount');
            $table->string('status', 20)->default('pending')->index(); // pending | paid | cancelled | expired
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
