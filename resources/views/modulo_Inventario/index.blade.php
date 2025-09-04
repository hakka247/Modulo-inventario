<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Módulo Inventario
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Bienvenida -->
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">
                <h3 class="text-2xl font-bold mb-2">Bienvenido</h3>
                <p class="text-gray-700">Módulo Inventario.</p>
            </div>

            <!-- Tarjetas con enlaces -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                <a href="{{ route('dashboard') }}" class="inline-block text-blue-600 hover:underline mb-6">
                    ← Volver al Dashboard
                </a>

                <a href="{{ route('producto') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Productos</h4>
                    <p class="text-gray-700">Administrar productos.</p>
                </a>

                <a href="{{ route('modulo_inventario.categories.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Categorías</h4>
                    <p class="text-gray-700">Administrar categorías.</p>
                </a>

                <a href="{{ route('modulo_inventario.suppliers.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Proveedores</h4>
                    <p class="text-gray-700">Administrar proveedores.</p>
                </a>

                <a href="{{ route('modulo_inventario.material.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Materiales</h4>
                    <p class="text-gray-700">Administrar materiales.</p>
                </a>

                <a href="{{ route('modulo_inventario.categoriesmaterial.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Categorías de materiales</h4>
                    <p class="text-gray-700">Administrar categorías de materiales.</p>
                </a>

                <a href="{{ route('modulo_inventario.suppliersmaterial.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Proveedores de materiales</h4>
                    <p class="text-gray-700">Administrar proveedores de materiales.</p>
                </a>

                <a href="{{ route('modulo_inventario.warehouses.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Almacenes</h4>
                    <p class="text-gray-700">Administrar almacenes.</p>
                </a>

                <a href="{{ route('modulo_inventario.locacionesinventario.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Locaciones bodega</h4>
                    <p class="text-gray-700">Administrar rack, pasillo, estantes.</p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
