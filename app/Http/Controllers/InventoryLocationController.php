<?php

namespace App\Http\Controllers;

use App\Models\InventoryLocation;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class InventoryLocationController extends Controller
{
    public function index() {
        $locations = InventoryLocation::with('warehouse')->get();
        return view('modulo_inventario.locacionesinventario.index', compact('locations'));
    }

    public function create() {
        $warehouses = Warehouse::all();
        return view('modulo_inventario.locacionesinventario.create', compact('warehouses'));
    }

    public function store(Request $request) {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'rack' => 'required|string|max:50',
            'aisle' => 'required|string|max:50',
            'shelf' => 'required|string|max:50',
        ]);

        InventoryLocation::create($request->all());

        return redirect()->route('modulo_inventario.locacionesinventario.index');
    }

    public function edit($id) {
        $location = InventoryLocation::findOrFail($id);
        $warehouses = Warehouse::all();
        return view('modulo_inventario.locacionesinventario.edit', compact('location', 'warehouses'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'rack' => 'required|string|max:50',
            'aisle' => 'required|string|max:50',
            'shelf' => 'required|string|max:50',
        ]);

        $location = InventoryLocation::findOrFail($id);
        $location->update($request->all());

        return redirect()->route('modulo_inventario.locacionesinventario.index');
    }

    public function destroy($id) {
        InventoryLocation::destroy($id);
        return redirect()->route('modulo_inventario.locacionesinventario.index');
    }
}
