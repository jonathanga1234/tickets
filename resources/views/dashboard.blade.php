<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
            @if(auth()->user()->role === 1)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
          

                <a href="{{ route('usuarios.index') }}" class="block bg-white p-6 rounded shadow hover:bg-gray-100 transition">
                    <h3 class="text-lg font-semibold mb-2">Usuarios</h3>
                    <p class="text-gray-700 text-2xl">{{ $totalUsuarios }}</p>
                </a>
                <a href="{{ route('tickets.index') }}" class="flex flex-col justify-center items-center bg-white p-6 rounded-2xl shadow-md hover:bg-gray-100 transition min-h-[150px] text-center">
        <h3 class="text-lg font-semibold mb-2">Mis Tickets</h3>
        <p class="text-gray-700 text-3xl font-bold">{{ $totalTickets }}</p>
    </a>
             <a href="{{ route('reportes.menu') }}" 
   class="flex flex-col justify-center items-center bg-white p-6 rounded-2xl shadow-md hover:bg-gray-100 transition min-h-[150px] text-center">
    <h3 class="text-lg font-semibold mb-2">Reporte</h3>
    <p class="text-gray-700 text-3xl font-bold">{{ $totalTickets }}</p>
</a>
                  
                </div>
            @elseif(auth()->user()->role === 2)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <a href="{{ route('tickets.index') }}" class="flex flex-col justify-center items-center bg-white p-6 rounded-2xl shadow-md hover:bg-gray-100 transition min-h-[150px] text-center">
        <h3 class="text-lg font-semibold mb-2">Mis Tickets</h3>
        <p class="text-gray-700 text-3xl font-bold">{{ $totalTickets }}</p>
    </a>
</div>

            @endif
            @if(auth()->user()->role === 3)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <a href="{{ route('tickets.soportista.index') }}" class="flex flex-col justify-center items-center bg-white p-6 rounded-2xl shadow-md hover:bg-gray-100 transition min-h-[150px] text-center">
                <h3 class="text-lg font-semibold mb-2">Mis Tickets</h3>
                <p class="text-gray-700 text-3xl font-bold">{{ $totalTickets }}</p>
            </a>

            <a href="{{ route('reportes.menu') }}" 
   class="flex flex-col justify-center items-center bg-white p-6 rounded-2xl shadow-md hover:bg-gray-100 transition min-h-[150px] text-center">
    <h3 class="text-lg font-semibold mb-2">Reporte</h3>
    <p class="text-gray-700 text-3xl font-bold">{{ $totalTickets }}</p>
</a>
</div>
            @endif
        </div>
    </div>
</x-app-layout>
