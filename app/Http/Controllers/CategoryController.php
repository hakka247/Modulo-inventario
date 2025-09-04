<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Mostrar todas las categorías.
     */
    public function index()
    {
        $categories = Category::paginate(10);
        return view('modulo_inventario.categories.index', compact('categories'));
    }


     public function categories()
    {
        $categories = Category::paginate(10);
        return view('Modulo_Inventario.Categories.index', compact('categories'));
    }
    /**
     * Mostrar formulario para crear nueva categoría.
     */
    public function create()
    {
        return view('Modulo_Inventario.Categories.create');
    }

    /**
     * Guardar nueva categoría.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ]);

        Category::create($request->only('name', 'description'));

        return redirect()->route('modulo_inventario.categories.index')
                         ->with('success', 'Categoría creada correctamente.');
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Category $category)
    {
        return view('Modulo_Inventario.Categories.edit', compact('category'));
    }

    /**
     * Actualizar categoría.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:1000',
        ]);

        $category->update($request->only('name', 'description'));

        return redirect()->route('modulo_inventario.categories.index')
                         ->with('success', 'Categoría actualizada correctamente.');
    }

    /**
     * Eliminar categoría.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('modulo_inventario.categories.index')
                         ->with('success', 'Categoría eliminada correctamente.');
    }
}
