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
        Schema::create('contact_operateurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom_agent');
            $table->string('postnom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('sexe');
            $table->string('fonction')->nullable();
            $table->string('telephone');
            $table->string('email');
            $table->foreignId('operateur_id')->constrained('operateurs')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_operateurs');
    }
};
