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
        Schema::create('contacts_fournisseur_devices', function (Blueprint $table) {
            $table->id();
            $table->string('nom_fournisseur_device');
            $table->string('postnom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('sexe');
            $table->string('fonction')->nullable();
            $table->string('telephone');
            $table->string('email');
            $table->foreignId('fournisseur__device_id')->constrained('fournisseur_devices')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts_fournisseur_devices');
    }
};
