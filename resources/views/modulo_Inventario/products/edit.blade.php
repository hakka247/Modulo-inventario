<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Editar Producto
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

                <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block font-semibold mb-1">Nombre del Producto</label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name', $product->name) }}"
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
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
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
                                <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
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
                        >{{ old('description', $product->description) }}</textarea>
                    </div>

                    <!-- Precios y cantidad -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="purchase_price" class="block font-semibold mb-1">Precio Compra</label>
                            <input 
                                type="number" step="0.01" name="purchase_price" id="purchase_price"
                                value="{{ old('purchase_price', $product->purchase_price) }}" required
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div>
                            <label for="sale_price" class="block font-semibold mb-1">Precio Venta</label>
                            <input 
                                type="number" step="0.01" name="sale_price" id="sale_price"
                                value="{{ old('sale_price', $product->sale_price) }}" required
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div>
                            <label for="quantity" class="block font-semibold mb-1">Cantidad</label>
                            <input 
                                type="number" name="quantity" id="quantity"
                                value="{{ old('quantity', $product->quantity) }}" required
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-center gap-4 mt-6">
                        <a href="{{ route('modulo_inventario.products.index') }}" 
                           class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 z-10">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 z-10">
                            Actualizar Producto
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
