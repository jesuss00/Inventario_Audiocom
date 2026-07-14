<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $fillable = [
        'piso', 
        'producto_id', 
        'cantidad', 
        'tipo', 
        'forma_pago', 
        'valor_pago', 
        'observacion'
    ];

    // Relación para saber de qué producto es el movimiento
    public function producto() {
        return $this->belongsTo(Producto::class);
    }
}