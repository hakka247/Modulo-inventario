<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Editar Almacén
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">

                <a href="{{ route('modulo_inventario.warehouses.index') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Volver a Almacenes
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

                <form action="{{ route('modulo_inventario.warehouses.update', $warehouse) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-semibold mb-1">Nombre</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $warehouse->name) }}"
                            required
                            maxlength="50"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <label for="address" class="block font-semibold mb-1">Dirección</label>
                        <input
                            type="text"
                            name="address"
                            id="address"
                            value="{{ old('address', $warehouse->address) }}"
                            required
                            maxlength="100"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <label for="manager" class="block font-semibold mb-1">Encargado</label>
                        <input
                            type="text"
                            name="manager"
                            id="manager"
                            value="{{ old('manager', $warehouse->manager) }}"
                            required
                            maxlength="50"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                    </div>

                    <div>
                        <button type="submit" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">
                            Actualizar Almacén
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
