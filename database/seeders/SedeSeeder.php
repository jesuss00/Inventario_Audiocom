<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sede;

class SedeSeeder extends Seeder
{
    public function run(): void
    {
        $sedes = [
            ['nombre' => 'Armenia', 'ubicacion' => 'General'],
            ['nombre' => 'Barranquilla', 'ubicacion' => 'General'],
            ['nombre' => 'Bogotá', 'ubicacion' => 'Calle 90'],
            ['nombre' => 'Bucaramanga', 'ubicacion' => 'General'],
            ['nombre' => 'Cali', 'ubicacion' => 'Gold'],
            ['nombre' => 'Cali', 'ubicacion' => 'Piso 4'],
            ['nombre' => 'Cartagena', 'ubicacion' => 'General'],
            ['nombre' => 'Cúcuta', 'ubicacion' => 'General'],
            ['nombre' => 'Girardot', 'ubicacion' => 'General'],
            ['nombre' => 'Ibagué', 'ubicacion' => 'General'],
            ['nombre' => 'Manizales', 'ubicacion' => 'General'],
            ['nombre' => 'Medellín', 'ubicacion' => 'Colinas del Poblado'],
            ['nombre' => 'Medellín', 'ubicacion' => 'San Francisco'],
            ['nombre' => 'Montería', 'ubicacion' => 'General'],
            ['nombre' => 'Neiva', 'ubicacion' => 'General'],
            ['nombre' => 'Pasto', 'ubicacion' => 'General'],
            ['nombre' => 'Pereira', 'ubicacion' => 'General'],
            ['nombre' => 'Popayán', 'ubicacion' => 'General'],
            ['nombre' => 'Santa Marta', 'ubicacion' => 'General'],
            ['nombre' => 'Sincelejo', 'ubicacion' => 'General'],
            ['nombre' => 'Valledupar', 'ubicacion' => 'General'],
        ];

        foreach ($sedes as $sede) {
            Sede::create($sede);
        }
    }
}