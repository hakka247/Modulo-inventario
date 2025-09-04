<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Editar Categoría</h2>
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

                <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-semibold mb-1">Nombre</label>
                        <input type="text" name="name" id="name"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                               required value="{{ old('name', $category->name) }}">
                    </div>

                    <div>
                        <label for="description" class="block font-semibold mb-1">Descripción</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="flex justify-center gap-4">
                        <a href="{{ route('categories.index') }}"
                           class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancelar</a>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
