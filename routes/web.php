<?php

use App\Http\Controllers\InventarioController;
use Illuminate\Support\Facades\Route;

// Al entrar a la raíz, se ejecuta el método index y le ponemos el nombre que el HTML está buscando
Route::get('/', [InventarioController::class, 'index'])->name('sede.index');



// Mantenemos esta por si acaso la usas en otro lado
Route::get('/piso/{piso}', [InventarioController::class, 'index'])->name('piso.index.old');

// Ruta para guardar movimientos manuales
Route::post('/movimiento', [InventarioController::class, 'store'])->name('movimiento.store');

// Ruta exclusiva para capturar el archivo Excel desde el Modal
Route::post('/inventario/importar', [InventarioController::class, 'importarExcel'])->name('inventario.importar.procesar');