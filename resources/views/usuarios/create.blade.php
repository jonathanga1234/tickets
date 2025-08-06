<x-app-layout>
    <div class="max-w-4xl mx-auto py-12">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Crear nuevo usuario</h2>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700">Nombre</label>
                    <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name') }}" required>
                    @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Correo electrónico</label>
                    <input type="email" name="email" class="w-full border rounded p-2" value="{{ old('email') }}" required>
                    @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Contraseña</label>
                    <input type="password" name="password" class="w-full border rounded p-2" required>
                    @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Rol</label>
                    <select name="role_id" class="w-full border rounded p-2" required>
                        <option value="">Seleccione un rol</option>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->id }}">{{ $rol->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <button type="submit" 
    style="
        background-color: #2563EB; /* azul */
        color: white;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    "
    onmouseover="this.style.backgroundColor='#1D4ED8'"
    onmouseout="this.style.backgroundColor='#2563EB'"
>
    + Crear Usuario
</button>


            </form>
        </div>
    </div>
</x-app-layout>
