<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    use HasFactory;

    // Protegemos la tabla correcta en plural
    protected $table = 'sedes';

    // Campos que el Seeder tiene permiso de llenar
    protected $fillable = ['nombre', 'ubicacion'];
}