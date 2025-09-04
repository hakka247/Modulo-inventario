<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Crear Producto
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">

                <a href="{{ route('modulo_inventario.products.index') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver al Inventario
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

                <form action="{{ route('modulo_inventario.products.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block font-semibold mb-1">Nombre del Producto</label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name') }}"
                            required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <!-- Categoría -->
                    <div>
                        <label for="category_id" class="block font-semibold mb-1">Categoría</label>
                        <select name="category_id" id="category_id" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">Selecciona categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Proveedor -->
                    <div>
                        <label for="supplier_id" class="block font-semibold mb-1">Proveedor</label>
                        <select name="supplier_id" id="supplier_id" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">Selecciona proveedor</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="description" class="block font-semibold mb-1">Descripción</label>
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="3"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >{{ old('description') }}</textarea>
                    </div>

                    <!-- Precios y cantidad -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="purchase_price" class="block font-semibold mb-1">Precio Compra</label>
                                <input 
                                    type="number" 
                                    name="purchase_price" 
                                    id="purchase_price"
                                    value="{{ old('purchase_price') }}" 
                                    required 
                                    step="0.01"
                                    min="1"
                                    inputmode="decimal"
                                    pattern="^\d+(\.\d{1,2})?$"
                                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                />
                        </div>
                        <div>
                            <label for="sale_price" class="block font-semibold mb-1">Precio Venta</label>
                                <input 
                                    type="number" 
                                    name="sale_price" 
                                    id="sale_price"
                                    value="{{ old('sale_price') }}" 
                                    required 
                                    step="0.01"
                                    min="1"
                                    inputmode="decimal"
                                    pattern="^\d+(\.\d{1,2})?$"
                                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                />
                        </div>
                        <div>
                            <label for="cost" class="block font-semibold mb-1">Costo</label>
                                <input 
                                    type="number" 
                                    name="cost" 
                                    id="cost"
                                    value="{{ old('cost', 1) }}" 
                                    required 
                                    step="0.01"
                                    min="1"
                                    inputmode="decimal"
                                    pattern="^\d+(\.\d{1,2})?$"
                                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"

                                />

                            >
                        </div>
                        <div>
                            <label for="quantity" class="block font-semibold mb-1">Cantidad</label>
                           <input 
                                type="number" 
                                name="quantity" 
                                id="quantity"
                                value="{{ old('quantity') }}" 
                                required 
                                step="1"
                                min="1"
                                inputmode="numeric"
                                pattern="^\d+$"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-center gap-4 mt-6">
                        <a href="{{ route('modulo_inventario.products.index') }}" 
                           class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 z-10">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 z-10">
                            Guardar Producto
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
