<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sede;
use App\Models\Producto;
use App\Models\Movimiento;
use App\Models\Inventario;
use App\Imports\InventarioImport;
use Maatwebsite\Excel\Facades\Excel;

class InventarioController extends Controller
{
    // Carga la página principal filtrando por Sede y opcionalmente por Piso
    public function index(Request $request)
    {
        // 1. Obtener todas las sedes para el listado de la barra lateral
        $sedes = Sede::orderBy('nombre')->get();

        // 2. Definir la sede activa. Si no viene ninguna en la URL, tomamos la primera por defecto (ej: Armenia)
        $sedeId = $request->get('sede_id');
        $sedeActiva = $sedeId ? Sede::findOrFail($sedeId) : $sedes->first();

        // 3. Manejar los pisos. Si es Bogotá, por defecto miramos el Piso 2 a menos que elijan otro.
        $piso = null;
        if (strtolower($sedeActiva->nombre) === 'bogotá') {
            $piso = $request->get('piso', 2);
            // Validamos que el piso esté en el rango correcto
            if ($piso < 2 || $piso > 5) {
                $piso = 2;
            }
        }


        $buscar = $request->get('buscar');

        // 4. Traer los productos registrados en el inventario de ESTA sede (y piso si aplica)
        // Usamos "with('producto')" para que cargue los códigos y nombres sin hacer consultas extra
        $inventario = Inventario::with('producto')
            ->where('sede_id', $sedeActiva->id)
            ->when($piso, function ($query) use ($piso) {
                return $query->where('piso', $piso);
            })
            
            // [NUEVO] Si el usuario escribió algo y dio Enter, filtramos por código o nombre del producto
            ->when(!empty(trim($buscar)), function ($query) use ($buscar) {
            return $query->whereHas('producto', function ($q) use ($buscar) {
                $q->where('codigo_producto', 'LIKE', "%{$buscar}%")
                  ->orWhere('nombre_producto', 'LIKE', "%{$buscar}%");
            });
        })
        ->get();

        // 5. Productos globales disponibles para el selector del Modal de "Nuevo Movimiento"
        $productosDisponibles = Producto::orderBy('nombre_producto')->get();

        return view('inventario', compact('sedes', 'sedeActiva', 'inventario', 'piso', 'productosDisponibles'));
    }

    // Guarda el movimiento (Venta o Entrada) y actualiza la tabla de inventarios en tiempo real
    public function store(Request $request)
    {
        $request->validate([
            'sede_id'     => 'required|exists:sedes,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad'    => 'required|integer|min:1',
            'tipo'        => 'required|in:entrada,salida',
            'piso'        => 'nullable|integer'
        ]);

        // 1. Registrar el movimiento en el historial de auditoría
        Movimiento::create([
            'sede_id'     => $request->sede_id,
            'piso'        => $request->piso,
            'producto_id' => $request->producto_id,
            'cantidad'    => $request->cantidad,
            'tipo'        => $request->tipo,
            'forma_pago'  => $request->tipo == 'salida' ? $request->forma_pago : null,
            'valor_pago'  => $request->tipo == 'salida' ? $request->valor_pago : 0,
            'observacion' => $request->observacion,
        ]);

        // 2. ACTUALIZAR EL INVENTARIO EN TIEMPO REAL
        // Buscamos la casilla exacta de este producto en esta sede/piso
        $inventarioItem = Inventario::where('sede_id', $request->sede_id)
            ->where('producto_id', $request->producto_id)
            ->when($request->piso, function ($query) use ($request) {
                return $query->where('piso', $request->piso);
            })
            ->first();

        // Si por alguna razón el producto no estaba inicializado en esta sede, lo creamos
        if (!$inventarioItem) {
            $inventarioItem = Inventario::create([
                'sede_id'     => $request->sede_id,
                'producto_id' => $request->producto_id,
                'piso'        => $request->piso,
                'entradas'    => 0,
                'salidas'     => 0,
                'stock_actual'=> 0
            ]);
        }

        // Modificamos los acumuladores según el tipo de movimiento
        if ($request->tipo === 'entrada') {
            $inventarioItem->entradas += $request->cantidad;
            $inventarioItem->stock_actual += $request->cantidad;
        } else {
            $inventarioItem->salidas += $request->cantidad;
            $inventarioItem->stock_actual -= $request->cantidad;
        }
        
        $inventarioItem->save();

        return back()->with('success', 'Movimiento registrado correctamente y stock actualizado.');
    }

    
    // ==========================================
    //    NUEVO MÉTODO: PROCESAR EL EXCEL MIGRADO
    // ==========================================
   public function importarExcel(Request $request)
    {
        ini_set('memory_limit', '1024M');
        // 2. ¡NUEVO! Quitamos el límite de 30 segundos (0 significa infinito/ilimitado)
        set_time_limit(0);

        $request->validate([
            'sede_id' => 'required|exists:sedes,id',
            'piso'    => 'nullable|integer',
        ]);

        try {
            if (!$request->hasFile('excel_file')) {
                return back()->with('error', 'El servidor no recibió ningún archivo. Verifica el tamaño o el nombre del input.');
            }

            Excel::import(
                new InventarioImport($request->sede_id, $request->piso), 
                $request->file('excel_file')
            );

            return back()->with('success', '¡Excelente! Sede poblada con éxito desde el archivo Excel. Todo se inicializó en 0.');
        } catch (\Throwable $e) {
            // Cambiamos el return por un dd() definitivo para forzar a Laravel a escupir el error real en pantalla
            dd(
                '--- ERROR DETECTADO EN LA IMPORTACIÓN ---',
                'Mensaje: ' . $e->getMessage(),
                'Archivo: ' . $e->getFile(),
                'Línea: ' . $e->getLine()
            );
        }
    }
}