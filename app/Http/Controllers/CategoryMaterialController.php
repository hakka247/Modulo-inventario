<?php

namespace App\Http\Controllers;

use App\Models\MaterialCategory;
use Illuminate\Http\Request;

class CategoryMaterialController extends Controller
{
    public function index()
    {
        $categories = MaterialCategory::all();
        return view('modulo_inventario.categoriesmaterial.index', compact('categories'));
    }

    public function create()
    {
        return view('modulo_inventario.categoriesmaterial.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:material_categories,name',
        ]);

        MaterialCategory::create($validated);

        return redirect()->route('modulo_inventario.categoriesmaterial.index')
                         ->with('success', 'Categoría creada correctamente.');
    }

    public function edit($name)
    {
        $materialCategory = MaterialCategory::where('name', $name)->firstOrFail();
        return view('modulo_inventario.categoriesmaterial.edit', compact('materialCategory'));
    }

    public function update(Request $request, $name)
    {
        $materialCategory = MaterialCategory::where('name', $name)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:material_categories,name,' . $materialCategory->name . ',name',
        ]);

        $materialCategory->update($validated);

        return redirect()->route('modulo_inventario.categoriesmaterial.index')
                         ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy($name)
    {
        $materialCategory = MaterialCategory::where('name', $name)->firstOrFail();

        $materialCategory->delete();

        return redirect()->route('modulo_inventario.categoriesmaterial.index')
                         ->with('success', 'Categoría eliminada correctamente.');
    }
}
