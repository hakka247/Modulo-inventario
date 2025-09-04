<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Productos
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            

            <!-- Tabla de productos -->
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">

                <a href="{{ route('storagesahboard') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a inventario
                </a>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 space-y-4 md:space-y-0">
                    <input id="searchInput" type="text" placeholder="Buscar por ID o nombre..."
                        class="px-4 py-2 border border-gray-300 rounded w-full md:w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-400"/>

                    <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded w-full md:w-1/4 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Todas las Categorías</option>
                        @foreach ($categories as $category)
                            <option value="{{ strtolower($category->name) }}">{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <a href="{{ route('products.create') }}"
                        class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 text-center md:w-auto">
                        + Agregar Producto
                    </a>
                </div>

                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="w-full text-sm text-left text-gray-700">
                        <thead class="text-xs uppercase bg-white text-gray-700">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Nombre</th>
                                <th class="px-6 py-3">Categoría</th>
                                <th class="px-6 py-3">Descripción</th>
                                <th class="px-6 py-3">Creado</th>
                                <th class="px-6 py-3">Actualizado</th>
                                <th class="px-6 py-3">Editar</th>
                                <th class="px-6 py-3">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @foreach ($products as $product)
                                <tr class="bg-white border-b">
                                    <td class="px-6 py-4">{{ $product->id }}</td>
                                    <td class="px-6 py-4">{{ $product->name }}</td>
                                    <td class="px-6 py-4">{{ $product->category->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ $product->description }}</td>
                                    <td class="px-6 py-4">{{ $product->created_at->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4">{{ $product->updated_at->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('products.edit', $product->id) }}"
                                            class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 mr-2">Editar</a>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const tableBody = document.getElementById('tableBody');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const categoryTerm = categoryFilter.value.toLowerCase();
            const rows = tableBody.getElementsByTagName('tr');

            for (let row of rows) {
                const id = row.cells[0].textContent.toLowerCase();
                const name = row.cells[1].textContent.toLowerCase();
                const category = row.cells[2].textContent.toLowerCase();

                const matchesSearch = id.includes(searchTerm) || name.includes(searchTerm);
                const matchesCategory = categoryTerm === '' || category === categoryTerm;

                row.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
            }
        }

        searchInput.addEventListener('keyup', filterTable);
        categoryFilter.addEventListener('change', filterTable);
    </script>
    @endpush
</x-app-layout>
