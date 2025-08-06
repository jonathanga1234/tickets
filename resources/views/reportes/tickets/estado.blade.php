<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-6">
        <h1 class="text-3xl font-bold mb-6">Reporte: Tickets por Estado</h1>

        <table class="min-w-full bg-white shadow rounded">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Estado</th>
                    <th class="py-2 px-4 border-b">Cantidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ticketsPorEstado as $item)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $item->estado }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $item->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

<a href="{{ route('reportes.menu') }}" class="text-blue-600 hover:underline">
    ← Volver al menú
</a>
    </div>
</x-app-layout>
