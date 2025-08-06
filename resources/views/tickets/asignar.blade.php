<x-app-layout>
    <h2>Asignar soportista al ticket #{{ $ticket->id }}</h2>

    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <form action="{{ route('tickets.asignar', $ticket->id) }}" method="POST">
        @csrf

        <label for="soportista_id">Soportista:</label>
        <select name="soportista_id" id="soportista_id" required>
            @foreach($soportistas as $soportista)
                <option value="{{ $soportista->id }}" {{ $ticket->soportista_id == $soportista->id ? 'selected' : '' }}>
                    {{ $soportista->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Asignar</button>
    </form>
    </x-app-layout>
