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
        Schema::create('sistema_control_portatiles_roles', function (Blueprint $table) {
            $table->id('idRol');
            $table->string('nombreRol', 50)->nullable();
            $table->string('instructor', 50)->nullable();
            $table->string('encargado', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sistema_control_portatiles_roles');
    }
};
