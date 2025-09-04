<?php

namespace App\Http\Controllers;

use App\Models\SupplierMaterial;
use Illuminate\Http\Request;

class SupplierMaterialController extends Controller
{
    // Mostrar listado de proveedores de materiales
    public function index()
    {
        $suppliers = SupplierMaterial::all();
        return view('modulo_inventario.suppliersmaterial.index', compact('suppliers'));
    }

    // Mostrar formulario para crear nuevo proveedor
    public function create()
    {
        return view('modulo_inventario.suppliersmaterial.create');
    }
    
    // Guardar nuevo proveedor en BD
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        SupplierMaterial::create($request->all());

        return redirect()->route('modulo_inventario.suppliersmaterial.index')
                         ->with('success', 'Proveedor creado correctamente.');
    }

    // Mostrar formulario para editar proveedor existente
    public function edit($id)
        {
    $supplierMaterial = SupplierMaterial::findOrFail($id);
    return view('modulo_inventario.suppliersmaterial.edit', compact('supplierMaterial'));
    }


    // Actualizar proveedor en BD
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        $supplier = SupplierMaterial::findOrFail($id);
        $supplier->update($request->all());

        return redirect()->route('modulo_inventario.suppliersmaterial.index')
                         ->with('success', 'Proveedor actualizado correctamente.');
    }

    // Eliminar proveedor
    public function destroy($id)
    {
        SupplierMaterial::destroy($id);
        return redirect()->route('modulo_inventario.suppliersmaterial.index')
                         ->with('success', 'Proveedor eliminado correctamente.');
    }
}
