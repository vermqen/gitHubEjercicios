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
        Schema::create('sistema_control_portatiles_asignacion', function (Blueprint $table) {
            $table->id('idAsignacion');
            $table->string('documento', 50)->index();
            $table->string('placa', 50)->index();
            $table->date('fechaAsignacion');
            $table->dateTime('horaAsignacion');
            $table->unsignedBigInteger('idEstado')->nullable()->index();

            $table->foreign('documento')
                  ->references('documento')
                  ->on('sistema_control_portatiles_usuarios')
                  ->onDelete('cascade');

            $table->foreign('placa')
                  ->references('placa')
                  ->on('sistema_control_portatiles_portatiles')
                  ->onDelete('cascade');

            $table->foreign('idEstado')
                  ->references('idEstado')
                  ->on('sistema_control_portatiles_estados_portatiles')
                  ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sistema_control_portatiles_asignacion');
    }
};
