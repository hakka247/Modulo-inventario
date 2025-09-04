<x-app-layout>
    <x-slot name="header">
        <h2 class="text-white text-xl font-semibold leading-tight">
            Categorías de Materiales
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <a href="{{ route('storagesahboard') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a inventario
                </a>

            <!-- Encabezado y botón -->
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-white">Listado</h3>
                
                <a href="{{ route('modulo_inventario.categoriesmaterial.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition duration-200">
                    + Nueva Categoría
                </a>
            </div>

            <!-- Mensaje éxito -->
            @if(session('success'))
                <div class="p-4 mb-4 text-green-800 bg-green-200 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabla -->
            <div class="bg-white shadow rounded-xl overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100 text-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nombre</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-gray-50">
                                {{-- Si quieres mostrar un id, asegúrate que exista --}}
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $category->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $category->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800 space-x-4">
                                    <a href="{{ route('modulo_inventario.categoriesmaterial.edit', $category->name) }}"
                                       class="text-blue-600 hover:underline transition duration-150">
                                        Editar
                                    </a>
                                    <form action="{{ route('modulo_inventario.categoriesmaterial.destroy', $category->name) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline transition duration-150">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    No hay categorías registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
