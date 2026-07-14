<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sede_id')->constrained('sedes')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->integer('piso')->nullable(); 
            
            $table->integer('cantidad');
            $table->enum('tipo', ['entrada', 'salida']); 
            $table->string('forma_pago')->nullable();
            $table->decimal('valor_pago', 12, 2)->nullable();
            $table->string('observacion')->nullable(); 
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};