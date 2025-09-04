<x-app-layout>
    <x-slot name="header">
        <h2 class="text-white text-xl font-semibold leading-tight">Material Suppliers</h2>
    </x-slot>

    <div class="py-10 px-6 bg-white shadow rounded-lg">
        <div class="flex justify-between items-center mb-4">
                <a href="{{ route('storagesahboard') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a inventario
                </a>
            
            <h3 class="text-lg font-bold text-gray-800">Lista de proveedores</h3>
            <a href="{{ route('modulo_inventario.suppliersmaterial.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add Supplier</a>
        </div>
        

        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Nombre</th>
                    <th class="p-2 border">Contacto</th>
                    <th class="p-2 border">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($suppliers as $supplier)
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border">{{ $supplier->id }}</td>
                        <td class="p-2 border">{{ $supplier->name }}</td>
                        <td class="p-2 border">{{ $supplier->contact }}</td>
                        <td class="p-2 border">
                            <a href="{{ route('modulo_inventario.suppliersmaterial.edit', $supplier->id) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('modulo_inventario.suppliersmaterial.destroy', $supplier->id) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
