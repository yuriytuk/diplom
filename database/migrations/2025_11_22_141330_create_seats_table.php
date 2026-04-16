<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hall_id')->constrained()->onDelete('cascade');
            $table->integer('row'); // номер ряда
            $table->integer('seat'); // номер места в ряду
            $table->enum('type', ['vip', 'prime', 'no_chair'])->default('prime');
            $table->timestamps();

            // Уникальность: в одном зале не может быть двух мест с одинаковым рядом и номером места
            $table->unique(['hall_id', 'row', 'seat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};