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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('numagent');
            $table->string('name');
            $table->string('hotel');
            $table->string('villeH');
            $table->string('address');
            $table->string('email');
            $table->integer('phone');
            $table->date('date1');
            $table->date('date2');
            $table->integer('nbrperso');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
