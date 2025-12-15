<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProveedorProductoController extends Controller
{
    public function index(Proveedor $proveedor)
    {
        $proveedor->load('productos');
        
        $allProducts = Producto::whereNotIn('id', $proveedor->productos->pluck('id'))->get();

        return view('proveedores.productos.index', compact('proveedor', 'allProducts'));
    }

    public function store(Request $request, Proveedor $proveedor)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
        ]);

        $proveedor->productos()->syncWithoutDetaching([$request->producto_id]);

        return redirect()->route('proveedores.productos.index', $proveedor)
            ->with('success', 'Producto vinculado correctamente.');
    }

    public function destroy(Proveedor $proveedor, Producto $producto)
    {
        $proveedor->productos()->detach($producto->id);

        return redirect()->route('proveedores.productos.index', $proveedor)
            ->with('success', 'Producto desvinculado.');
    }
}