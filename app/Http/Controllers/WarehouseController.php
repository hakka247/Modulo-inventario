<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    // Mostrar listado de almacenes
    public function index() {
        $warehouses = Warehouse::all();
        return view('modulo_inventario.warehouses.index', compact('warehouses'));
    }

    // Mostrar formulario para crear nuevo almacén
    public function create() {
        return view('modulo_inventario.warehouses.create');
    }

    // Guardar nuevo almacén en la base de datos
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:50',
            'address' => 'required|string|max:100',
            'manager' => 'required|string|max:50',
        ]);

        Warehouse::create($request->all());

        return redirect()->route('modulo_inventario.warehouses.index');
    }

    // Mostrar formulario para editar almacén existente
    public function edit($id) {
        $warehouse = Warehouse::findOrFail($id);
        return view('modulo_inventario.warehouses.edit', compact('warehouse'));
    }

    // Actualizar almacén en la base de datos
    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:50',
            'address' => 'required|string|max:100',
            'manager' => 'required|string|max:50',
        ]);

        $warehouse = Warehouse::findOrFail($id);
        $warehouse->update($request->all());

        return redirect()->route('modulo_inventario.warehouses.index');
    }

    // Eliminar almacén
    public function destroy($id) {
        Warehouse::destroy($id);
        return redirect()->route('modulo_inventario.warehouses.index');
    }
}
