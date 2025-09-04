<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('Modulo_Inventario.Suppliers.index', compact('suppliers'));
    }

    public function proveedor() 
    {
        $suppliers = Supplier::all();
        return view('Modulo_Inventario.Suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('Modulo_Inventario.Suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:suppliers,name',
            'phone'       => 'required|string|max:50',
            'email'       => 'required|email|max:250',
            'address'     => 'required|string|max:250',
            'description' => 'nullable|string',
        ]);

        Supplier::create([
            'name'        => $request->name,
            'phone'       => $request->phone,
            'email'       => $request->email,
            'address'     => $request->address,
            'description' => $request->description,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('Modulo_Inventario.Suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:suppliers,name,' . $supplier->id,
            'phone'       => 'required|string|max:50',
            'email'       => 'required|email|max:250',
            'address'     => 'required|string|max:250',
            'description' => 'nullable|string',
        ]);

        $supplier->update([
            'name'        => $request->name,
            'phone'       => $request->phone,
            'email'       => $request->email,
            'address'     => $request->address,
            'description' => $request->description,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
