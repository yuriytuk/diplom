<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reserve', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('film_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('seat_id')->constrained()->onDelete('cascade');
            $table->integer('price');
            $table->enum('status', ['reserved', 'confirmed', 'cancelled', 'used'])->default('reserved');
            $table->string('ticket_code');
            
            // Временные метки бронирования
            $table->timestamp('reserved_at')->nullable(); // когда место забронировано
            $table->timestamp('expires_at')->nullable();  // до какого времени место занято
            
            $table->timestamps();

            // Индексы для оптимизации
            $table->index(['film_session_id']);
            $table->index(['user_id']);
            $table->index(['status']);
            $table->index(['expires_at']); // индекс для очистки истекших броней
            $table->index('ticket_code');

            // Уникальный индекс: одно место на сеанс можно забронировать только один раз
            $table->unique(['film_session_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::table('reserve', function (Blueprint $table) {
            $table->dropColumn(['reserved_at', 'expires_at']);
            $table->dropIndex(['expires_at']);
        });

        Schema::dropIfExists('reserve');
    }
};