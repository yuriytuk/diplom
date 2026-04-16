<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void  
    {
        Schema::create('halls', function (Blueprint $table) {
            $table->id();
            $table->string('title_hall'); // название зала
            $table->integer('vip_price')->nullable(); // цена за VIP место
            $table->integer('prime_price')->nullable(); // цена за простое место
            $table->boolean('is_active')->default(false); // активность зала - по умолчанию неактивен
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halls');
    }
};
