<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Lista de Usuarios</h2>
                    <a href="{{ route('usuarios.create') }}" 
                       class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-gray-100 font-semibold px-6 py-3 rounded-lg shadow-lg transition duration-300 ease-in-out">
                       + Crear
                    </a>
                </div>

                @if(session('success'))
                    <div class="text-green-600 mb-4">{{ session('success') }}</div>
                @endif

                <table class="min-w-full bg-white">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">Nombre</th>
                            <th class="border px-4 py-2">Correo</th>
                            <th class="border px-4 py-2">Rol</th>
                            <th class="border px-4 py-2">Estado</th>
                            <th class="border px-4 py-2">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $usuario)
                            <tr>
                                <td class="border px-4 py-2">{{ $usuario->name }}</td>
                                <td class="border px-4 py-2">{{ $usuario->email }}</td>
                                <td class="border px-4 py-2">{{ $usuario->getRelation('role')->name ?? 'Sin rol' }}</td>
                                <td class="border px-4 py-2">
                                    @if ($usuario->is_active)
                                        <span class="text-green-600 font-semibold">Activo</span>
                                    @else
                                        <span class="text-red-600 font-semibold">Inactivo</span>
                                    @endif
                                </td>
                                <td class="border px-4 py-2">
                                    <form action="{{ route('usuarios.toggleEstado', $usuario) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas cambiar el estado?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
    class="px-4 py-2 rounded text-white font-semibold"
    style="{{ $usuario->is_active ? 'background-color: #dc2626;' : 'background-color: #16a34a;' }}"
    onmouseover="this.style.backgroundColor='{{ $usuario->is_active ? '#b91c1c' : '#15803d' }}'"
    onmouseout="this.style.backgroundColor='{{ $usuario->is_active ? '#dc2626' : '#16a34a' }}'">
    {{ $usuario->is_active ? 'Desactivar' : 'Activar' }}
</button>

                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
