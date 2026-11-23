
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
        $t->id();
        $t->string('code')->unique();
        $t->foreignId('user_id')->constrained()->cascadeOnDelete();
        $t->date('visit_date');
        $t->unsignedBigInteger('total_amount');
        $t->string('status')->default('pending')->index(); // pending|paid|cancelled|expired
        $t->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
