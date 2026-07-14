<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audiocom Inventario - {{ $sedeActiva->nombre }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <style>
        /* Aumentamos el ancho base del sidebar de 16% a 22% aproximadamente para dar más aire */
        .sidebar { 
            min-height: 100vh; 
            background: #212529; 
            color: white; 
            padding-top: 20px; 
        }
        .sidebar a { 
            color: #adb5bd; 
            text-decoration: none; 
            display: block; 
            padding: 10px 15px; 
            white-space: nowrap; /* Evita que el texto largo salte de línea */
        }
        .sidebar a:hover { 
            background: #343a40; 
            color: white; 
        }
        .active-piso { 
            background: #0d6efd !important; 
            font-weight: bold; 
            color: white !important; 
        }
        .active-sede { 
            border-left: 4px solid #0d6efd; 
            color: white !important; 
            background: #2c3034; 
        }
        .scroll-sedes { 
            max-height: 50vh; 
            overflow-y: auto; 
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
    <nav class="col-md-3 col-lg-2 sidebar d-none d-md-block">
            <h4 class="text-center text-white fw-bold">AUDIOCOM</h4>
            <hr>
            
            <p class="text-white-50 px-3 mb-1 small fw-bold text-uppercase">Sedes</p>
            <div class="scroll-sedes mb-3">
                @foreach($sedes as $s)
                    <a href="{{ route('sede.index', ['sede_id' => $s->id]) }}" 
                       class="{{ $sedeActiva->id == $s->id ? 'active-sede' : '' }} py-2 small d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">{{ mb_strtoupper($s->nombre, 'UTF-8') }}</span> 
                        <small class="text-info opacity-75 pe-2" style="font-size: 0.75rem;">({{ mb_strtoupper($s->ubicacion, 'UTF-8') }})</small>
                    </a>
                @endforeach
            </div>

            <hr>

            <p class="text-white-50 px-3 mb-1 small fw-bold text-uppercase">Ubicación Actual</p>
            
            @if(\Illuminate\Support\Str::slug($sedeActiva->nombre) === 'bogota')
                <a href="{{ route('sede.index', ['sede_id' => $sedeActiva->id, 'piso' => 2]) }}" class="{{ $piso == 2 ? 'active-piso' : '' }}">PISO 2</a>
                <a href="{{ route('sede.index', ['sede_id' => $sedeActiva->id, 'piso' => 3]) }}" class="{{ $piso == 3 ? 'active-piso' : '' }}">PISO 3</a>
                <a href="{{ route('sede.index', ['sede_id' => $sedeActiva->id, 'piso' => 4]) }}" class="{{ $piso == 4 ? 'active-piso' : '' }}">PISO 4</a>
                <a href="{{ route('sede.index', ['sede_id' => $sedeActiva->id, 'piso' => 5]) }}" class="{{ $piso == 5 ? 'active-piso' : '' }}">PISO 5</a>
            @else
                <a href="#" class="active-piso">INVENTARIO GENERAL</a>
            @endif

            <hr>
            <a href="#" class="text-warning fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalImportarExcel">
                POBLAR SEDE (EXCEL)
            </a>
        </nav>

        <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
            
            @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <<div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
            <div>
                <h2 class="mb-0">Sede: {{ mb_strtoupper($sedeActiva->nombre, 'UTF-8') }}</h2>
                <small class="text-muted">Ubicación: {{ $sedeActiva->ubicacion }} {!! $piso ? " - <strong>Piso $piso</strong>" : "" !!}</small>
             </div>
                <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalMovimiento">
                    + Nuevo Movimiento
                 </button>
            </div>
            
            <div class="row mb-3">
    <div class="col-md-4">
        <form method="GET" class="input-group">
            <input type="hidden" name="sede_id" value="{{ $sedeActiva->id }}">
            @if($piso)
                <input type="hidden" name="piso" value="{{ $piso }}">
            @endif

            <input type="text" name="buscar" class="form-control text-dark border-secondary" 
                   placeholder="Buscar por código o nombre del producto" 
                   value="{{ request('buscar') }}">
            
            <button class="btn btn-dark" type="submit"> Buscar</button>
            
            @if(request('buscar'))
                <a href="{{ url()->current() }}?sede_id={{ $sedeActiva->id }}{{ $piso ? '&piso='.$piso : '' }}" class="btn btn-outline-danger">❌ Limpiar</a>
            @endif
        </form>
    </div>
</div>
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th class="text-center">Entradas</th>
                            <th class="text-center">Salidas</th>
                            <th class="text-center">Stock Actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventario as $item)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $item->producto->codigo_producto }}</span></td>
                            <td><strong>{{ $item->producto->nombre_producto }}</strong></td>
                            <td class="text-center text-success">{{ $item->entradas ?? 0 }}</td>
                            <td class="text-center text-danger">{{ $item->salidas ?? 0 }}</td>
                            <td class="text-center fw-bold {{ $item->stock_actual < 5 ? 'text-danger' : 'text-success' }}">
                                {{ $item->stock_actual ?? 0 }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                🚫 No hay productos registrados aquí. Abre el asistente "Poblar Sede" abajo a la izquierda para cargar el Excel.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="modalImportarExcel" tabindex="-1" aria-labelledby="modalImportarExcelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"> <div class="modal-content text-dark">
            
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalImportarExcelLabel">POBLAR SEDE (EXCEL)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('inventario.importar.procesar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <input type="hidden" name="sede_id" value="{{ $sedeActiva->id }}">
                <input type="hidden" name="piso" value="{{ $piso }}">

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary text-uppercase small mb-2">
                            Selecciona el archivo Excel (.xlsx)
                        </label>
                        <input type="file" name="excel_file" class="form-control" accept=".xlsx, .xls" required>
                    </div>
                    
                    <div class="alert alert-light border text-muted py-2 small mb-0 d-flex align-items-center">
                        <span class="me-2">ℹ️</span>
                        <span>Se indexarán los productos nuevos y el stock actual se inicializará en 0 de forma limpia.</span>
                    </div>
                </div>
                
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-warning fw-bold text-uppercase px-4">Iniciar Carga Masiva</button>
                </div>
            </form>

        </div>
    </div>
</div>


<div class="modal fade" id="modalMovimiento" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('movimiento.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="sede_id" value="{{ $sedeActiva->id }}">
            <input type="hidden" name="piso" value="{{ $piso }}">
            
            <div class="modal-header">
                <h5 class="modal-title">Registrar Movimiento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Producto</label>
                    <select name="producto_id" class="form-select" required>
                        @foreach($productosDisponibles as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre_producto }} ({{ $p->codigo_producto }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" id="tipo_movimiento" class="form-select" required onchange="toggleVentaFields()">
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida (Venta)</option>
                        </select>
                    </div>
                </div>

                <div id="campos_venta" style="display: none;">
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Forma de Pago</label>
                        <select name="forma_pago" class="form-select">
                            <option value="CONSIGNACIONES">CONSIGNACIONES</option>
                            <option value="EFECTIVO">EFECTIVO</option>
                            <option value="KUIKASH">KUIKASH</option>
                            <option value="PAIYU">PAIYU</option>
                            <option value="VAUCHER - TARJETA">VAUCHER - TARJETA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Valor en Pesos ($)</label>
                        <input type="number" name="valor_pago" class="form-control" placeholder="0">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Observación (Opcional)</label>
                    <textarea name="observacion" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Guardar Registro</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleVentaFields() {
        // Se limpia la validación de texto de estilos que tenías antes
        const tipo = document.getElementById('tipo_movimiento').value;
        const camposVenta = document.getElementById('campos_venta');
        camposVenta.style.display = (tipo === 'salida') ? 'block' : 'none';
    }
</script>
</body>
</html>