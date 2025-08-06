<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-6 space-y-6">

        <!-- Encabezado con enlace a bitácora -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Mis Tickets Asignados</h1>
            <a href="{{ route('tickets.soportista.bitacora') }}" 
               class="text-blue-600 hover:underline font-semibold">
                📜 Ver bitácora
            </a>
        </div>

        @forelse ($tickets as $ticket)
            <a href="{{ route('tickets.soportista.show', $ticket->id) }}" 
               class="block bg-white rounded-lg shadow-md p-6 hover:bg-gray-100 transition-all">

                <h2 class="text-2xl font-semibold mb-4">Ticket #{{ $ticket->id }}</h2>

                <div class="space-y-2 text-gray-800">
                    <!-- Descripción -->
                    <p><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>

                    <!-- Estado -->
                    <p>
                        <strong>Estado:</strong> 
                        <span class="capitalize">{{ $ticket->estado }}</span>
                    </p>

                    <!-- Categoría con color -->
                    <p>
                        <strong>Categoría:</strong> 
                        <span style="color: {{ $ticket->color_categoria }}; font-weight: 700;">
                            {{ ucfirst($ticket->categoria) ?? 'Sin categoría' }}
                        </span>
                    </p>

                    <!-- Fecha de creación -->
                    <p>
                        <strong>Creado:</strong> 
                        <span class="{{ $ticket->vencido ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                            {{ $ticket->created_at->format('d/m/Y H:i') }}
                        </span>
                    </p>

                    <!-- Aviso si está vencido -->
                    @if($ticket->vencido)
                        <p class="text-red-700 font-bold">
                            ⚠ Ticket vencido ({{ $ticket->horas_transcurridas }} horas transcurridas)
                        </p>
                    @endif
                </div>
            </a>
        @empty
            <p class="text-gray-600">No tienes tickets asignados por el momento.</p>
        @endforelse
    </div>
</x-app-layout>
