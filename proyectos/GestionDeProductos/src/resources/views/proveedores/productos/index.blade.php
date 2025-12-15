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
                    <th>Nombre</th>
                    <th>Productos que surte</th>
                    <th style="width: 300px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proveedores as $proveedor)
                <tr>
                    <td>
                        <strong>{{ $proveedor->nombre }}</strong><br>
                        <small class="text-muted">{{ $proveedor->email }}</small>
                    </td>
                    
                    <td>
                        @forelse($proveedor->productos as $producto)
                            <span class="badge bg-secondary">
                                {{-- Truco para que salga el nombre sí o sí --}}
                                {{ $producto->nombre ?? $producto->name ?? 'Sin Nombre' }}
                            </span>
                        @empty
                            <span class="text-muted small">Sin productos asignados</span>
                        @endforelse
                    </td>

                    <td>
                        <div class="d-flex gap-2">
                            
                            <a href="{{ route('proveedores.productos.index', $proveedor->id) }}" class="btn btn-sm btn-info text-white">
                                📦 Catálogo
                            </a>

                            <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-sm btn-warning">
                                ✏️ Editar
                            </a>

                            <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" onsubmit="return confirm('¿Borrar este proveedor?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    🗑️ Borrar
                                </button>
                            </form>
                            
                        </div>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No hay proveedores. ¡Crea uno!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection