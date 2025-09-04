<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\Unit;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        // Carga materiales con sus categorías y unidades paginados
        $materials = Material::with(['category', 'unit'])->paginate(10);
        return view('modulo_inventario.material.index', compact('materials'));
    }

    public function create()
    {
        $categories = MaterialCategory::all();
        $units = Unit::all();
        return view('modulo_inventario.material.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        // Validación
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:material_categories,id',
            'unit_id' => 'required|exists:units,id',
        ]);

        // Crear nuevo material con datos validados
        Material::create($validated);

        return redirect()->route('modulo_inventario.material.index')
                         ->with('success', 'Material creado correctamente.');
    }

    public function edit(Material $material)
    {
        $categories = MaterialCategory::all();
        $units = Unit::all();
        return view('modulo_inventario.material.edit', compact('material', 'categories', 'units'));
    }

    public function update(Request $request, Material $material)
    {
        // Validar datos
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:material_categories,id',
            'unit_id' => 'required|exists:units,id',
        ]);

        // Actualizar material
        $material->update($validated);

        return redirect()->route('modulo_inventario.material.index')
                         ->with('success', 'Material actualizado correctamente.');
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return redirect()->route('modulo_inventario.material.index')
                         ->with('success', 'Material eliminado correctamente.');
    }
}
