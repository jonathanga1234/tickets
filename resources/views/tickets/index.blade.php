<x-app-layout>
<div class="max-w-6xl mx-auto py-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold">Mis Tickets</h2>

<a href="{{ route('tickets.create') }}" 
   style="
       background-color: #2563eb; /* azul */
       color: white;
       padding: 10px 24px;
       border-radius: 8px;
       font-weight: 600;
       text-decoration: none;
       display: inline-block;
       box-shadow: 0 4px 6px rgba(0,0,0,0.1);
       transition: background-color 0.3s ease;
   "
   onmouseover="this.style.backgroundColor='#1e40af'"
   onmouseout="this.style.backgroundColor='#2563eb'"
>
    Crear nuevo ticket
</a>

    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($tickets->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-2 rounded">
            No has creado ningún ticket aún.
        </div>
    @else
        <div class="grid gap-4">
            @foreach ($tickets as $ticket)
                <div class="bg-white border rounded shadow p-4">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-lg font-semibold">Ticket #{{ $ticket->id }}</h3>
                        <span class="px-3 py-1 rounded text-sm font-medium 
                            @if($ticket->estado == 'Pendiente') bg-yellow-200 text-yellow-800 
                            @elseif($ticket->estado == 'En Proceso') bg-blue-200 text-blue-800 
                            @else bg-green-200 text-green-800 @endif">
                            {{ $ticket->estado }}
                        </span>
                    </div>

                    <p><strong>Tipo:</strong> {{ $ticket->tipo }}</p>
                    <p><strong>Departamento:</strong> {{ $ticket->departamento }}</p>
                    <p><strong>Fecha de creación:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

                    <p><strong>Soportista:</strong> {{ $ticket->soportista?->name ?? 'Sin asignar' }}</p>

                    @if ($ticket->evidencia)
                        <div class="mt-2">
                            <strong>Evidencia:</strong><br>
                            <a href="{{ asset('storage/' . $ticket->evidencia) }}" target="_blank">
                                <img src="{{ asset('storage/' . $ticket->evidencia) }}" alt="Evidencia" class="w-48 rounded border mt-2">
                            </a>
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-3">
    <a href="{{ route('tickets.show', $ticket->id) }}" class="text-blue-600 hover:underline mr-4">
        Ver detalles y seguimiento
    </a>

    @if(auth()->user()->role === 1) 
        <a href="{{ route('tickets.asignar.form', $ticket->id) }}"
           style="display: inline-block; background-color: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; text-decoration: none;">
           Asignar Soportista
        </a>
    @endif
</div>

                </div>
            @endforeach
        </div>
    @endif

</div>
</x-app-layout>
