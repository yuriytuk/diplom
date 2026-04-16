<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    // фильм (один ко многим)
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('poster')->nullable(); // постер фильма
            $table->string('title'); // название фильма
            $table->text('description')->nullable(); //описание фильма
            $table->string('country')->nullable(); // страна производства фильма
            $table->integer('duration')->nullable(); // продолжительность фильма в минутах
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
