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
        Schema::create('fobs', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('campboss_id');
            $table->foreignId('hotel_id');
            $table->foreignId('chambre_id');
            $table->string('nom_client');
            $table->string('postnom_client')->nullable();
            $table->string('prenom_client')->nullable();
            $table->string('genre');
            $table->integer('petit_dej')->nullable();
            $table->integer('dejeuner')->nullable();
            $table->integer('diner')->nullable();
            $table->foreignId('companie_id');
            $table->foreignId('costcenter_id');
            $table->string('type_de_cout');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fobs');
    }
};
