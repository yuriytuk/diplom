<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // создание сессий фильмов в кинозалах
    public function up(): void
    {
        Schema::create('film_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id')->constrained()->onDelete('cascade'); // ссылка на таблицу фильмов.
            $table->foreignId('hall_id')->constrained()->onDelete('cascade'); // ссылка на таблицу залов.
            $table->dateTime('start_time');
            $table->dateTime('end_time');             
            $table->index(['hall_id', 'start_time']);
            $table->index(['film_id', 'start_time']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('film_sessions');
    }
};
