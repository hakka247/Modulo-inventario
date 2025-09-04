<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Editar Material
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">

                <a href="{{ route('modulo_inventario.material.index') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a Materiales
                </a>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('modulo_inventario.material.update', $material) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-semibold mb-1">Nombre</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $material->name) }}"
                            required
                            maxlength="50"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <label for="quantity" class="block font-semibold mb-1">Cantidad</label>
                        <input
                            type="number"
                            name="quantity"
                            id="quantity"
                            value="{{ old('quantity', $material->quantity) }}"
                            required
                            min="0"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <label for="purchase_price" class="block font-semibold mb-1">Precio de Compra</label>
                        <input
                            type="number"
                            name="purchase_price"
                            id="purchase_price"
                            value="{{ old('purchase_price', $material->purchase_price) }}"
                            required
                            min="0"
                            step="0.01"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <label for="category_id" class="block font-semibold mb-1">Categoría</label>
                        <select name="category_id" id="category_id" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">Seleccione categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $material->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="unit_id" class="block font-semibold mb-1">Unidad</label>
                        <select name="unit_id" id="unit_id" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">Seleccione unidad</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id', $material->unit_id) == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-center gap-4 mt-6">
                        <a href="{{ route('modulo_inventario.material.index') }}"
                           class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Actualizar Material
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
