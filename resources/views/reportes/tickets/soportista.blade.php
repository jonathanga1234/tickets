<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-6">
        <h1 class="text-3xl font-bold mb-6">Reporte: Tickets por Soportista</h1>

        @if($ticketsPorSoportista->count() > 0)
            <table class="min-w-full bg-white shadow rounded overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-3 px-4 text-left">Soportista</th>
                        <th class="py-3 px-4 text-center">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ticketsPorSoportista as $item)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 px-4">
                                {{ $item->soportista->name ?? 'Sin asignar' }}
                            </td>
                            <td class="py-2 px-4 text-center">
                                {{ $item->total }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-600">No hay tickets registrados para mostrar en este reporte.</p>
        @endif

        <div class="mt-6">
            <a href="{{ route('reportes.menu') }}" class="text-blue-600 hover:underline">
    ← Volver al menú
</a>

        </div>
    </div>
</x-app-layout>
