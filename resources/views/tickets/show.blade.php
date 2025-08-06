<x-app-layout>
<div class="max-w-4xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Detalle del Ticket #{{ $ticket->id }}</h2>

    <!-- Información del Ticket -->
    <div class="bg-white p-6 rounded shadow space-y-4">
        <p><strong>Nombre:</strong> {{ $ticket->nombre }}</p>
        <p><strong>Cédula:</strong> {{ $ticket->cedula }}</p>
        <p><strong>Departamento:</strong> {{ $ticket->departamento }}</p>
        <p><strong>Contacto:</strong> {{ $ticket->contacto }}</p>
        <p><strong>Correo:</strong> {{ $ticket->correo }}</p>
        <p><strong>Tipo de problema:</strong> {{ $ticket->tipo }}</p>
        <p><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>
        <p><strong>Estado actual:</strong> 
            <span class="px-3 py-1 rounded text-sm font-medium 
                @if($ticket->estado == 'Pendiente') bg-yellow-200 text-yellow-800 
                @elseif($ticket->estado == 'En Proceso') bg-blue-200 text-blue-800 
                @else bg-green-200 text-green-800 @endif">
                {{ $ticket->estado }}
            </span>
        </p>
        <p><strong>Soportista asignado:</strong> {{ $ticket->soportista?->name ?? 'Sin asignar' }}</p>

        @if ($ticket->evidencia)
            <div>
                <strong>Evidencia enviada:</strong><br>
                <img src="{{ asset('storage/' . $ticket->evidencia) }}" alt="Evidencia" class="w-48 rounded border mt-2">
            </div>
        @endif
    </div>

    <!-- Seguimiento -->
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4">Seguimiento del Caso</h3>

        @if($ticket->seguimientos->isEmpty())
            <p class="bg-yellow-100 border border-yellow-300 text-yellow-800 px-4 py-2 rounded">
                Aún no hay seguimiento por parte del soporte técnico.
            </p>
        @else
            <div class="space-y-4">
                @foreach($ticket->seguimientos as $seguimiento)
                    <div class="bg-gray-50 border border-gray-200 p-4 rounded">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-semibold text-sm">{{ $seguimiento->soportista->name }}</span>
                            <span class="text-sm text-gray-500">{{ $seguimiento->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="text-gray-700">{{ $seguimiento->comentario }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Botón para volver -->
    <div class="mt-6">
        <a href="{{ route('tickets.index') }}" class="text-blue-600 hover:underline">← Volver a mis tickets</a>
    </div>
</div>
</x-app-layout>
