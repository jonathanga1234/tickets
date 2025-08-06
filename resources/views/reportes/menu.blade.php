<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 px-6">
        <h1 class="text-3xl font-bold mb-8">📊 Módulo de Reportes</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Reporte por Estado -->
            <a href="{{ route('reportes.tickets.estado') }}" 
               class="bg-white shadow-md rounded-lg p-6 hover:bg-blue-50 transition-all border border-gray-200">
                <h2 class="text-xl font-semibold text-blue-600 mb-2">Tickets por Estado</h2>
                <p class="text-gray-600 text-sm">Cantidad de tickets agrupados por estado actual.</p>
            </a>

            <!-- Reporte por Usuario -->
            <a href="{{ route('reportes.tickets.usuario') }}" 
               class="bg-white shadow-md rounded-lg p-6 hover:bg-blue-50 transition-all border border-gray-200">
                <h2 class="text-xl font-semibold text-blue-600 mb-2">Tickets por Usuario</h2>
                <p class="text-gray-600 text-sm">Tickets creados por cada usuario.</p>
            </a>

            <!-- Reporte por Soportista -->
            <a href="{{ route('reportes.tickets.soportista') }}" 
               class="bg-white shadow-md rounded-lg p-6 hover:bg-blue-50 transition-all border border-gray-200">
                <h2 class="text-xl font-semibold text-blue-600 mb-2">Tickets por Soportista</h2>
                <p class="text-gray-600 text-sm">Tickets gestionados por cada soportista.</p>
            </a>

            <!-- Reporte por Tipo -->
            <a href="{{ route('reportes.tickets.tipo') }}" 
               class="bg-white shadow-md rounded-lg p-6 hover:bg-blue-50 transition-all border border-gray-200">
                <h2 class="text-xl font-semibold text-blue-600 mb-2">Tickets por Tipo</h2>
                <p class="text-gray-600 text-sm">Clasificación de tickets por tipo.</p>
            </a>

            <!-- Reporte por Categoría -->
            <a href="{{ route('reportes.tickets.categoria') }}" 
               class="bg-white shadow-md rounded-lg p-6 hover:bg-blue-50 transition-all border border-gray-200">
                <h2 class="text-xl font-semibold text-blue-600 mb-2">Tickets por Categoría</h2>
                <p class="text-gray-600 text-sm">Agrupación por prioridad o categoría.</p>
            </a>

            <!-- Todos los Tickets -->
            <a href="{{ route('reportes.tickets.todos') }}" 
               class="bg-white shadow-md rounded-lg p-6 hover:bg-blue-50 transition-all border border-gray-200">
                <h2 class="text-xl font-semibold text-blue-600 mb-2">Todos los Tickets</h2>
                <p class="text-gray-600 text-sm">Listado completo de todos los tickets registrados.</p>
            </a>

        </div>

        <div class="mt-8">
            <a href="{{ route('dashboard') }}" 
               class="text-blue-600 hover:underline">
               ← Volver al Dashboard
            </a>
        </div>
    </div>
</x-app-layout>
