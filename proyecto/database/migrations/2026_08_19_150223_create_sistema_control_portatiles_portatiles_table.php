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
        Schema::create('sistema_control_portatiles_portatiles', function (Blueprint $table) {
            $table->string('placa', 50)->primary();
            $table->string('marca', 50);
            $table->unsignedBigInteger('idEstado')->nullable()->index();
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
        Schema::dropIfExists('sistema_control_portatiles_portatiles');
    }
};
