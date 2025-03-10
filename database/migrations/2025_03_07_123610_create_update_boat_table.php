<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('boats', function (Blueprint $table) {
            $table->string('contract')->nullable()->change(); // Rendre la colonne nullable
        });
    }

    public function down()
    {
        Schema::table('boats', function (Blueprint $table) {
            $table->string('contract')->nullable(false)->change(); // Supprimer la nullable
        });
    }
};
