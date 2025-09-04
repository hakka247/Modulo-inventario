<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Lista de Materiales
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg overflow-hidden p-6 text-gray-900">
                <a href="{{ route('storagesahboard') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a inventario
                </a>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Materiales Registrados</h3>
                    <a href="{{ route('modulo_inventario.material.create') }}"
                       class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        + Nuevo Material
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700 text-left">
                            <tr>
                                <th class="px-4 py-2 border">#</th>
                                <th class="px-4 py-2 border">Nombre</th>
                                <th class="px-4 py-2 border">Cantidad</th>
                                <th class="px-4 py-2 border">Precio</th>
                                <th class="px-4 py-2 border">Categoría</th>
                                <th class="px-4 py-2 border">Unidad</th>
                                <th class="px-4 py-2 border">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-300">
                            @forelse ($materials as $material)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $material->id }}</td>
                                    <td class="px-4 py-2 border">{{ $material->name }}</td>
                                    <td class="px-4 py-2 border">{{ $material->quantity ?? '-' }}</td>
                                    <td class="px-4 py-2 border">$ {{ number_format($material->purchase_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 border">{{ $material->category->name ?? 'Sin categoría' }}</td>
                                    <td class="px-4 py-2 border">{{ $material->unit->abbreviation ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 border space-x-2">
                                        <a href="{{ route('modulo_inventario.material.edit', $material->id) }}"
                                           class="text-blue-600 hover:underline">Editar</a>
                                        <form action="{{ route('modulo_inventario.material.destroy', $material->id) }}" method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('¿Estás seguro de eliminar este material?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-gray-500">No hay materiales registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
