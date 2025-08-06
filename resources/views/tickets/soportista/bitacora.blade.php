<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-6 space-y-6">
        <h1 class="text-3xl font-bold mb-6">Bitácora de Tickets Finalizados</h1>

        @forelse ($tickets as $ticket)
            <div class="block bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold mb-4">Ticket #{{ $ticket->id }}</h2>
                <p><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>
                <p><strong>Finalizado el:</strong> {{ $ticket->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        @empty
            <p class="text-gray-600">No tienes tickets finalizados en la bitácora.</p>
        @endforelse

        <a href="{{ route('tickets.soportista.index') }}" 
           class="text-blue-600 hover:underline">
           ← Volver a mis tickets
        </a>
    </div>
</x-app-layout>
