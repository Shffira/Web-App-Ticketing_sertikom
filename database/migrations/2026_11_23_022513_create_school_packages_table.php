<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_packages', function (Blueprint $t) {
        $t->id();
        $t->string('name');
        $t->text('description')->nullable();
        $t->unsignedInteger('price_per_participant');
        $t->unsignedInteger('min_participants')->default(20);
        $t->text('facilities')->nullable();
        $t->boolean('is_active')->default(true);
        $t->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_packages');
    }
};
