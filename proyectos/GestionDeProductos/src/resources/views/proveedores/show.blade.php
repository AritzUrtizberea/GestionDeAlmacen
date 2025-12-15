@extends('layout')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Detalle del Proveedor: {{ $proveedor->nombre }}</h3>
            <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Volver al Listado</a>
        </div>
        
        <div class="card-body">
            <p><strong>Email:</strong> {{ $proveedor->email ?? 'No especificado' }}</p>
            <p><strong>Fecha de registro:</strong> {{ $proveedor->created_at->format('d/m/Y') }}</p>

            <hr>

            <h4>📦 Productos que surte este proveedor</h4>
            
            @if($proveedor->productos->count() > 0)
                <table class="table table-striped mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre del Producto</th>
                            <th>Precio (Ejemplo)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proveedor->productos as $producto)
                        <tr>
                            <td>{{ $producto->id }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ $producto->precio ?? 'Sin precio' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning mt-3">
                    Este proveedor no tiene productos asignados actualmente.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection