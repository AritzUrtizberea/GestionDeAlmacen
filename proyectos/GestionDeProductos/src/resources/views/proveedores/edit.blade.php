@extends('layout')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Proveedor: {{ $proveedor->nombre }}</h1>
    
    <div class="card">
        <div class="card-header bg-warning text-dark">Editar Datos del Proveedor</div>
        <div class="card-body">
            <form action="{{ route('proveedores.update', $proveedor->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Proveedor:</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $proveedor->nombre) }}" required>
                    @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $proveedor->email) }}">
                    @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="productos" class="form-label">Productos que surte:</label>
                    <select name="productos[]" id="productos" class="form-select" multiple size="7">
                        @foreach($productos as $producto)
                            <option value="{{ $producto->id }}" 
                                {{ in_array($producto->id, old('productos', $proveedor->productos->pluck('id')->toArray())) ? 'selected' : '' }}>
                                {{ $producto->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Mantén pulsado Ctrl (o Cmd en Mac) para seleccionar múltiples productos. Los productos azules ya están asociados.</small>
                    @error('productos') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Actualizar Proveedor</button>
                    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection