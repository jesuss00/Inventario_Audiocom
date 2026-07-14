<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventarios', function (Blueprint $table) {
            $table->id();
            // Llaves foráneas obligatorias
            $table->foreignId('sede_id')->constrained('sedes')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            
            $table->integer('piso')->nullable(); // Nullable para sedes sin pisos relacionales como Armenia
            $table->integer('entradas')->default(0);
            $table->integer('salidas')->default(0);
            $table->integer('stock_actual')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};