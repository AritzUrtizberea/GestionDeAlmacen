@extends('layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Listado de Proveedores</h1>
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
            + Nuevo Proveedor
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Productos que surte (Resumen)</th>
                    <th style="width: 250px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->id }}</td>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->email ?? 'N/A' }}</td>
                    
                    <td>
                        @forelse($proveedor->productos->take(3) as $producto) {{-- Muestra solo 3 para resumen --}}
                            <span class="badge bg-secondary me-1">{{ $producto->nombre }}</span>
                        @empty
                            <span class="text-muted small">Ninguno</span>
                        @endforelse
                        @if($proveedor->productos->count() > 3)
                            <span class="badge bg-info">+{{ $proveedor->productos->count() - 3 }} más</span>
                        @endif
                    </td>

                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('proveedores.productos.index', $proveedor->id) }}" class="btn btn-sm btn-info text-white" title="Gestionar Catálogo de Productos">
                                📦 Catálogo
                            </a>
                            <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-sm btn-warning" title="Editar Proveedor">
                                ✏️ Editar
                            </a>
                            <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este proveedor (y desvinculará sus productos)?');" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar Proveedor">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No hay proveedores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection