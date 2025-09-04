<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-900 to-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Bienvenida -->
            <div class="bg-white text-gray-900 rounded-xl shadow-lg p-6">
                <h3 class="text-2xl font-bold mb-2">Bienvenido</h3>
                <p class="text-gray-700">Estás conectado a tu sistema.</p>
            </div>

            <!-- Tarjetas con enlaces -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                <a href="{{ route('storagesahboard') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">inventario</h4>
                    <p class="text-gray-700">Gestiona tus productos disponibles.</p>
                </a>

                <a href="{{ route('customers.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Ventas</h4>
                    <p class="text-gray-700">Manajo de ventas, facturas y comisiones.</p>
                </a>

                <a href="{{ route('quotes.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Recursos Humanos</h4>
                    <p class="text-gray-700">Geestiona departamentos y sus empleados.</p>
                </a>
                
                <a href="{{ route('quotes.index') }}" class="bg-white text-gray-900 p-5 rounded-xl shadow-lg text-center hover:shadow-2xl transition">
                    <h4 class="text-lg font-semibold mb-1">Gestion de Proyectos</h4>
                    <p class="text-gray-700">Planificaion de el proyecto.</p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
