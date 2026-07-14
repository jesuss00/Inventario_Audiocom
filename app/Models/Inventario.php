<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;

    protected $table = 'inventarios';

    protected $fillable = [
        'sede_id',
        'producto_id',
        'piso',
        'entradas',
        'salidas',
        'stock_actual'
    ];

    // Relación para poder escribir $item->producto->nombre_producto en tu HTML
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    // Relación con la sede
    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }
}