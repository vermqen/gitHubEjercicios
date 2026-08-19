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
        Schema::create('sistema_control_portatiles_usuarios', function (Blueprint $table) {
            $table->string('documento', 50)->primary();
            $table->string('nombreCompleto', 255);
            $table->unsignedBigInteger('idRol')->nullable()->index();
            $table->foreign('idRol')
                  ->references('idRol')
                  ->on('sistema_control_portatiles_roles')
                  ->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sistema_control_portatiles_usuarios');
    }
};
