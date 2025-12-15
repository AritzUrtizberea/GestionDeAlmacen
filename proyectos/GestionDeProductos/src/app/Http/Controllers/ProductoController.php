<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        // CAMBIO: Variable en inglés $products
        // Usamos 'category' (singular) para la relación definida en el modelo
        $products = Producto::with('category')->get();

        // La vista espera $products. Carpeta 'products'.
        return view('products.index', compact('products'));
    }

    public function create()
    {
        // Necesitamos las categorías para el desplegable
        // CAMBIO: Variable en inglés $categories
        $categories = Categoria::all();
        
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Sin validaciones. Guarda 'name', 'price', 'stock', 'category_id'
        Producto::create($request->all());

        return redirect()->route('products.index');
    }

    public function show(Producto $product)
    {
        return redirect()->route('products.index');
    }

    public function edit(Producto $product)
    {
        // CAMBIO: Variable $categories para el desplegable
        $categories = Categoria::all();

        // Pasamos $product y $categories a la vista
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Producto $product)
    {
        $product->update($request->all());
        return redirect()->route('products.index');
    }

    public function destroy(Producto $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}