<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException; // <--- ¡Asegúrate de que esta línea esté aquí!


class CategoriaController extends Controller
{
    public function index()
    {
        // CAMBIO: La variable debe llamarse $categories (plural, inglés)
        $categories = Categoria::all();
        
        // La vista espera $categories, así que usamos compact('categories')
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        Categoria::create($request->all());
        return redirect()->route('categories.index');
    }

    public function show(Categoria $category) // Laravel inyecta $category automáticamente
    {
        return redirect()->route('categories.index');
    }

    public function edit(Categoria $category)
    {
        // En la ruta web.php al cambiar a 'categories', Laravel espera que el
        // parámetro de la ruta se mapee al modelo. 
        // La vista edit.blade.php usa $category, así que lo pasamos.
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Categoria $category)
    {
        $category->update($request->all());
        return redirect()->route('categories.index');
    }

    public function destroy(Categoria $category)
{
    try {
        // Intenta borrar la categoría
        $category->delete();

        // Si tiene éxito, redirige con un mensaje de éxito
        return redirect()->route('categories.index')->with('success', 'Categoría eliminada correctamente.');

    } catch (QueryException $e) {
        // Si ocurre la excepción (lanzada por ON DELETE RESTRICT)
        
        // El código de error SQLSTATE 23000 es el estándar para "Integridad de datos violada" (ForeignKey Constraint)
        if ($e->getCode() === '23000') {
            
            // Redirige hacia atrás con un mensaje de error y para el proceso
            return redirect()->back()->with('error', 'No se puede eliminar esta categoría porque tiene productos asociados. Borra primero los productos.');
        }

        // Si es otro tipo de error de consulta, lanzamos el error genérico
        throw $e;
    }
}
    public function indexConProductos()
{
    // Aquí ocurre la magia.
    // "Traeme todas las categorias Y (with) cárgame sus productos asociados"
    $categorias = Categoria::with('productos')->get();

    // Retornamos la vista nueva (que crearemos en el paso 4)
    return view('catalogo_completo', compact('categorias'));
}
}