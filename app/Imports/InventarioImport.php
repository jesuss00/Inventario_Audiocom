<?php

namespace App\Imports;

use App\Models\Producto;
use App\Models\Inventario;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class InventarioImport implements ToModel, WithStartRow
{
    protected $sedeId;
    protected $piso;

    // Recibimos la sede y el piso seleccionados desde el formulario web
    public function __construct($sedeId, $piso = null)
    {
        $this->sedeId = $sedeId;
        $this->piso = $piso;
    }

    /**
     * Le indicamos que empiece a leer desde la Fila 3.
     * Ignora la fila combinada superior (F/STOCK) y la fila de títulos.
     */
    public function startRow(): int
    {
        return 4;
    }

    public function model(array $row)
    {
        $codigoProducto = isset($row[1]) ? trim($row[1]) : ''; 

    // 2. Si el código está vacío, es nulo, o dice exactamente 'N/A', ignoramos la fila por completo
    if (empty($codigoProducto) || $codigoProducto === 'N/A' || $codigoProducto === 'n/a') {
        return null; // Al retornar null, Laravel Excel salta a la siguiente fila sin romper el script
    }
        // Mapeo por índices físicos de tu Google Sheets:
        // $row[1] -> Columna B: CODIGO DE PRODUCTO
        // $row[2] -> Columna C: DESCRIPCIÓN

        // 1. Limpieza básica: si la fila viene vacía en las columnas clave, la saltamos
        if (empty($row[1]) && empty($row[2])) {
            return null;
        }

        // Si por alguna razón vuelve a leer textos de cabecera, los ignoramos
        if ($row[1] === 'CODIGO DE PRODUCTO' || $row[2] === 'DESCRIPCIÓN') {
            return null;
        }

        $codigo = trim($row[1]);
        $descripcion = mb_strtoupper(trim($row[2]), 'UTF-8');

        // Definimos el criterio de búsqueda (Si no hay código o es N/A, buscamos por descripción)
        if (empty($codigo) || $codigo === 'N/A') {
            $buscaPor = ['nombre_producto' => $descripcion];
        } else {
            $buscaPor = ['codigo_producto' => $codigo];
        }

        // 2. BUSCAR O CREAR EL PRODUCTO GLOBALMENTE
        $producto = Producto::firstOrCreate(
            $buscaPor,
            [
                'codigo_producto' => (!empty($codigo)) ? $codigo : 'N/A',
                'nombre_producto' => $descripcion,
                'stock_minimo'    => 5
            ]
        );

        // 3. REGISTRAR EN LA SEDE TOTALMENTE DESDE CERO (NUEVO)
        return new Inventario([
            'sede_id'      => $this->sedeId,
            'producto_id'  => $producto->id,
            'piso'         => $this->piso,
            'entradas'     => 0, 
            'salidas'      => 0, 
            'stock_actual' => 0, // <--- Nace completamente en cero como me indicaste
        ]);
    }
}