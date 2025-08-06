<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 px-6">
        <h1 class="text-3xl font-bold mb-6">Reporte: Todos los Tickets</h1>

        @if($tickets->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white shadow rounded overflow-hidden">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-3 px-4 text-left">ID</th>
                            <th class="py-3 px-4 text-left">Descripción</th>
                            <th class="py-3 px-4 text-left">Estado</th>
                            <th class="py-3 px-4 text-left">Categoría</th>
                            <th class="py-3 px-4 text-left">Usuario</th>
                            <th class="py-3 px-4 text-left">Soportista</th>
                            <th class="py-3 px-4 text-left">Fecha Creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-4">{{ $ticket->id }}</td>
                                <td class="py-2 px-4">{{ Str::limit($ticket->descripcion, 50) }}</td>
                                <td class="py-2 px-4 capitalize">{{ $ticket->estado }}</td>
                                <td class="py-2 px-4 capitalize">{{ $ticket->categoria ?? 'Sin categoría' }}</td>
                                <td class="py-2 px-4">{{ $ticket->usuario->name ?? 'N/A' }}</td>
                                <td class="py-2 px-4">{{ $ticket->soportista->name ?? 'No asignado' }}</td>
                                <td class="py-2 px-4">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="mt-6">
                {{ $tickets->links() }}
            </div>
        @else
            <p class="text-gray-600">No hay tickets registrados.</p>
        @endif

        <div class="mt-6">
          <a href="{{ route('reportes.menu') }}" class="text-blue-600 hover:underline">
    ← Volver al menú
</a>

        </div>
    </div>
</x-app-layout>
