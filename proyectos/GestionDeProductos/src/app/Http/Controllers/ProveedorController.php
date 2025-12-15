<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::with('productos')->get();
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        $productos = Producto::all();
        return view('proveedores.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'productos' => 'nullable|array',
            'productos.*' => 'exists:productos,id',
        ]);

        $proveedor = Proveedor::create($request->only(['nombre', 'email']));

        if ($request->has('productos')) {
            $proveedor->productos()->sync($request->productos);
        }

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor creado correctamente.');
    }

    // El método 'show' ya no se usa directamente para un detalle, 
    // sino que la gestión de catálogo se hace con el recurso anidado.
    public function show($id) 
    {
        return redirect()->route('proveedores.productos.index', $id);
    }

    public function edit(Proveedor $proveedor)
    {
        $productos = Producto::all();
        return view('proveedores.edit', compact('proveedor', 'productos'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'productos' => 'nullable|array',
            'productos.*' => 'exists:productos,id',
        ]);

        $proveedor->update($request->only(['nombre', 'email']));
        
        // Sincroniza los productos. Si 'productos' no viene, usa un array vacío.
        $proveedor->productos()->sync($request->input('productos', []));

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete(); // Esto también elimina las relaciones en la tabla pivote
        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor eliminado correctamente.');
    }
}