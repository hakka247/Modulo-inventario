<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Suppliers</h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">
                
                <a href="{{ route('storagesahboard') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a inventario
                </a>

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-bold">Supplier List</h3>
                    <a href="{{ route('suppliers.create') }}"
                       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">+ Add Supplier</a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="bg-white text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Phone</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Address</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suppliers as $supplier)
                            <tr class="bg-white border-b">
                                <td class="px-6 py-4">{{ $supplier->id }}</td>
                                <td class="px-6 py-4">{{ $supplier->name }}</td>
                                <td class="px-6 py-4">{{ $supplier->phone }}</td>
                                <td class="px-6 py-4">{{ $supplier->email }}</td>
                                <td class="px-6 py-4">{{ $supplier->address }}</td>
                                <td class="px-6 py-4 flex gap-2">
                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                       class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500">Edit</a>
                                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
