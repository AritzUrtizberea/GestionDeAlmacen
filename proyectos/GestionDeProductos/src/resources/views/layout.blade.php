<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Gestión de Inventario</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    {{-- Usamos Route::has para evitar errores si la ruta no existe --}}
                    @if(Route::has('categories.index'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">Categorías</a>
                    </li>
                    @endif

                    @if(Route::has('products.index'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Productos</a>
                    </li>
                    @endif

                    @if(Route::has('catalogo.index'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('catalogo.index') }}">Catálogo Categorías</a>
                    </li>
                    @endif

                    @if(Route::has('proveedores.index'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('proveedores.index') }}">Proveedores</a>
                    </li>
                    @endif
                </ul>

                <ul class="navbar-nav ms-auto">
                    {{-- PROTECCIÓN: Solo mostramos esto si REALMENTE hay un usuario logueado --}}
                    @if(Auth::check()) 
                        <li class="nav-item">
                            {{-- PROTECCIÓN: Verificamos si la ruta de perfil existe --}}
                            <a class="nav-link btn btn-outline-light text-warning" 
                               href="{{ Route::has('users.show') ? route('users.show', Auth::user()->id) : '#' }}">
                                Hola, {{ Auth::user()->name }} 👤
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <span class="nav-link text-white-50">Sin Sesión (Revisa tu BD)</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center mt-5 py-3 bg-light">
        <hr>
        <p class="mb-0 text-muted">Proyecto CRUD Laravel &copy; {{ date('Y') }}</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>