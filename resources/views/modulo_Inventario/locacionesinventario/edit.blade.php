<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Editar Ubicación de Inventario
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">

                <a href="{{ route('modulo_inventario.locacionesinventario.index') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a Ubicaciones de Inventario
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

                <form action="{{ route('modulo_inventario.locacionesinventario.update', $location) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="warehouse_id" class="block font-semibold mb-1">Almacén</label>
                        <select name="warehouse_id" id="warehouse_id" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">Seleccione un almacén</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" {{ old('warehouse_id', $location->warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rack" class="block font-semibold mb-1">Rack</label>
                        <input
                            type="text"
                            name="rack"
                            id="rack"
                            value="{{ old('rack', $location->rack) }}"
                            required
                            maxlength="50"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <label for="aisle" class="block font-semibold mb-1">Pasillo</label>
                        <input
                            type="text"
                            name="aisle"
                            id="aisle"
                            value="{{ old('aisle', $location->aisle) }}"
                            required
                            maxlength="50"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <label for="shelf" class="block font-semibold mb-1">Estante</label>
                        <input
                            type="text"
                            name="shelf"
                            id="shelf"
                            value="{{ old('shelf', $location->shelf) }}"
                            required
                            maxlength="50"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div class="flex justify-center gap-4 mt-6">
                        <a href="{{ route('modulo_inventario.locacionesinventario.index') }}"
                           class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 z-10">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 z-10">
                            Actualizar Ubicación
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
