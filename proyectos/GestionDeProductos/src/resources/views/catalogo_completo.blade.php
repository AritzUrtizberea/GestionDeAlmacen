<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo Completo de Gestión</title>
    <style>
        /* Estilos simples para diferenciar zonas */
        body { font-family: sans-serif; padding: 20px; }
        .header-nav { margin-bottom: 20px; }
        .btn { text-decoration: none; padding: 5px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.9em; color: #333; }
        .btn-back { background-color: #333; color: white; }
        
        .categoria-container { border: 2px solid #444; margin-bottom: 30px; padding: 15px; border-radius: 8px; }
        .categoria-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        
        .producto-lista { list-style: none; padding: 0; }
        .producto-item { background-color: #f9f9f9; margin: 8px 0; padding: 10px; border-left: 5px solid #007bff; display: flex; justify-content: space-between; align-items: center; }
        
        /* Botones de acción */
        .actions { display: flex; gap: 5px; }
        .btn-edit { background-color: #ffc107; border-color: #e0a800; }
        .btn-delete { background-color: #dc3545; color: white; border-color: #dc3545; cursor: pointer; }
        form { display: inline; }
    </style>
</head>
<body>

    <div class="header-nav">
        <a href="{{ route('categories.index') }}" class="btn btn-back">⬅ Volver al Panel de Categorías</a>
    </div>

    <h1>Gestión del Catálogo Completo</h1>

    @if(session('success'))
        <div style="background: green; color: white; padding: 10px; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    @foreach($categorias as $categoria)
        
        <div class="categoria-container">
            
            <div class="categoria-header">
                <div>
                    <h2 style="margin: 0;">{{ $categoria->name }}</h2>
                    <small>{{ $categoria->description }}</small>
                </div>

                <div class="actions">
                    <a href="{{ route('categories.edit', $categoria->id) }}" class="btn btn-edit">Editar Cat.</a>

                    <form action="{{ route('categories.destroy', $categoria->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres borrar esta categoría y todos sus productos?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Borrar Cat.</button>
                    </form>
                </div>
            </div>

            @if($categoria->productos->count() > 0)
                <ul class="producto-lista">
                    @foreach($categoria->productos as $producto)
                        <li class="producto-item">
                            <div>
                                <strong>{{ $producto->name }}</strong> 
                                - ${{ $producto->price }} 
                                (Stock: {{ $producto->stock }})
                            </div>

                            <div class="actions">
                                <a href="{{ route('products.edit', $producto->id) }}" class="btn btn-edit">Editar</a>

                                <form action="{{ route('products.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Borrar producto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">X</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="color: #777; font-style: italic; margin-top: 10px;">No hay productos en esta categoría.</p>
            @endif
            
        </div>

    @endforeach

</body>
</html>