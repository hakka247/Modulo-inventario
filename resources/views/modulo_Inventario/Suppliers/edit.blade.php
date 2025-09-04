<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Edit Supplier</h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">
                
                <a href="{{ route('suppliers.index') }}" class="text-blue-600 hover:underline mb-6 inline-block">
                    ← Back to Suppliers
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

                <form action="{{ route('suppliers.update', $supplier) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-semibold mb-1">Name</label>
                        <input type="text" name="name" id="name"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                               required value="{{ old('name', $supplier->name) }}">
                    </div>

                    <div>
                        <label for="phone" class="block font-semibold mb-1">Phone</label>
                        <input type="text" name="phone" id="phone"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                               required value="{{ old('phone', $supplier->phone) }}">
                    </div>

                    <div>
                        <label for="email" class="block font-semibold mb-1">Email</label>
                        <input type="email" name="email" id="email"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                               required value="{{ old('email', $supplier->email) }}">
                    </div>

                    <div>
                        <label for="address" class="block font-semibold mb-1">Address</label>
                        <textarea name="address" id="address" rows="3"
                                  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                  required>{{ old('address', $supplier->address) }}</textarea>
                    </div>

                    <div class="flex justify-center gap-4">
                        <a href="{{ route('suppliers.index') }}"
                           class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancel</a>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
