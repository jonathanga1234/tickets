<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-semibold text-gray-900 mb-6">
            Detalle del Ticket #{{ $ticket->id }}
        </h1>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <!-- Descripción -->
            <div class="mb-4">
                <h2 class="text-lg font-medium text-gray-700">Descripción</h2>
                <p class="mt-1 text-gray-800">{{ $ticket->descripcion }}</p>
            </div>

            <!-- Estado -->
            <div class="mb-4">
                <h2 class="text-lg font-medium text-gray-700">Estado</h2>
                <p class="mt-1 capitalize font-semibold 
                    @if($ticket->estado == 'abierto') text-blue-600
                    @elseif($ticket->estado == 'en_revision') text-yellow-600
                    @elseif($ticket->estado == 'en_proceso') text-purple-600
                    @elseif($ticket->estado == 'finalizado') text-green-600
                    @endif">
                    {{ str_replace('_', ' ', ucfirst($ticket->estado)) }}
                </p>
            </div>

            <!-- Categoría -->
            <div class="mb-4">
                <h2 class="text-lg font-medium text-gray-700">Categoría / Prioridad</h2>
                @php
                    $colors = [
                        'alta' => '#dc2626',    // rojo
                        'medio' => '#b45309',   // amarillo oscuro
                        'bajo' => '#15803d',    // verde
                    ];
                    $color = $colors[$ticket->categoria] ?? '#374151'; // gris oscuro
                @endphp

                <p style="color: {{ $color }}; font-weight: 600; text-transform: capitalize; margin-top: 0.25rem;">
                    {{ $ticket->categoria ?? 'Sin categoría' }}
                </p>
            </div>

            <!-- Fecha -->
            <div class="mb-4">
                <h2 class="text-lg font-medium text-gray-700">Fecha de creación</h2>
                <p class="mt-1 text-gray-600">{{ $ticket->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <!-- Evidencia -->
            @if(!empty($ticket->evidencia_url))
                <div class="mb-4">
                    <h2 class="text-lg font-medium text-gray-700">Evidencia</h2>
                    <img src="{{ $ticket->evidencia_url }}" alt="Evidencia Ticket #{{ $ticket->id }}" class="mt-2 max-w-full rounded shadow" />
                </div>
            @endif

            <!-- Formulario para cambiar categoría y estado -->
            <form method="POST" action="{{ route('tickets.soportista.updateCategoria', $ticket->id) }}">
                @csrf
                @method('PUT')

                <!-- Cambiar categoría -->
                <label for="categoria" class="block font-medium text-gray-700 mb-1">Cambiar categoría</label>
                <select name="categoria" id="categoria" class="border rounded p-2 w-full max-w-xs mb-4">
                    <option value="bajo" {{ $ticket->categoria == 'bajo' ? 'selected' : '' }}>Bajo</option>
                    <option value="medio" {{ $ticket->categoria == 'medio' ? 'selected' : '' }}>Medio</option>
                    <option value="alta" {{ $ticket->categoria == 'alta' ? 'selected' : '' }}>Alta</option>
                </select>

                <!-- Cambiar estado -->
                <label for="estado" class="block font-medium text-gray-700 mb-1">Cambiar estado</label>
                <select name="estado" id="estado" class="border rounded p-2 w-full max-w-xs mb-4">
                    <option value="Abierto" {{ $ticket->estado == 'Abierto' ? 'selected' : '' }}>Abierto</option>
                    <option value="En Revisión" {{ $ticket->estado == 'En Revisión' ? 'selected' : '' }}>En revisión</option>
                    <option value="En Proceso" {{ $ticket->estado == 'En Proceso' ? 'selected' : '' }}>En proceso</option>
                    <option value="Finalizado" {{ $ticket->estado == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                </select>

                <!-- Botón guardar -->
                <div style="padding: 2rem;">
                    <button 
                        type="submit" 
                        style="
                            background-color: #2563eb;
                            color: white;
                            padding: 12px 24px;
                            border: none;
                            border-radius: 6px;
                            font-weight: bold;
                            font-size: 1rem;
                            cursor: pointer;
                        "
                        onmouseover="this.style.backgroundColor='#1e40af'"
                        onmouseout="this.style.backgroundColor='#2563eb'">
                        Guardar cambios
                    </button>
                </div>
            </form>

            <!-- Volver -->
            <a href="{{ route('tickets.soportista.index') }}" class="inline-block mt-6 text-blue-600 hover:underline">
                ← Volver a mis tickets
            </a>
        </div>
    </div>
</x-app-layout>
