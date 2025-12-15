@extends('layout')

@section('content')
    <div class="container">
        <h1 class="mb-4">Crear Nuevo Proveedor</h1>

        <div class="card">
            <div class="card-header bg-primary text-white">Datos del Proveedor</div>
            <div class="card-body">
                <form action="{{ route('proveedores.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Proveedor:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}"
                            required>
                        @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Selecciona Productos:</label>
                        <select name="productos[]" class="form-select" multiple size="5">
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}">
                                    {{-- TRUCO DE DEBUG: Imprimimos todo para ver cuál funciona --}}
                                    ID: {{ $producto->id }}
                                    | ES: {{ $producto->nombre ?? 'vacío' }}
                                    | EN: {{ $producto->name ?? 'vacío' }}
                                    | TI: {{ $producto->title ?? 'vacío' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">ℹ️ Mantén pulsado <b>Ctrl</b> (o Cmd) para seleccionar varios a la
                            vez.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">Guardar Proveedor</button>
                        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection