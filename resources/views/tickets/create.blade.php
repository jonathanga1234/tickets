<x-app-layout>

<div class="max-w-3xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Crear nuevo ticket</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label for="nombre" class="block font-medium mb-1">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required
                class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label for="cedula" class="block font-medium mb-1">Cédula</label>
            <input type="text" name="cedula" id="cedula" value="{{ old('cedula') }}" required
                class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label for="departamento" class="block font-medium mb-1">Departamento</label>
            <input type="text" name="departamento" id="departamento" value="{{ old('departamento') }}" required
                class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label for="contacto" class="block font-medium mb-1">Contacto</label>
            <input type="text" name="contacto" id="contacto" value="{{ old('contacto') }}" required
                class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label for="correo" class="block font-medium mb-1">Correo</label>
            <input type="email" name="correo" id="correo" value="{{ old('correo') }}" required
                class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label for="tipo" class="block font-medium mb-1">Tipo</label>
            <select name="tipo" id="tipo" required class="w-full border rounded px-3 py-2">
                <option value="">Seleccione...</option>
                <option value="Redes" @selected(old('tipo') == 'Redes')>Redes</option>
                <option value="Software" @selected(old('tipo') == 'Software')>Software</option>
                <option value="Hardware" @selected(old('tipo') == 'Hardware')>Hardware</option>
            </select>
        </div>

        <div>
            <label for="descripcion" class="block font-medium mb-1">Descripción del problema</label>
            <textarea name="descripcion" id="descripcion" rows="4" required
                class="w-full border rounded px-3 py-2">{{ old('descripcion') }}</textarea>
        </div>

        <div>
            <label for="evidencia" class="block font-medium mb-1">Evidencia (foto)</label>
            <input type="file" name="evidencia" id="evidencia" accept="image/*" class="w-full" />
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Enviar Ticket
        </button>
    </form>
</div>

</x-app-layout>
