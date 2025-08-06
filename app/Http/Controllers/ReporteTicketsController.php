<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User; // si necesitas info de usuarios/soportistas
use Illuminate\Support\Facades\DB;

class ReporteTicketsController extends Controller
{
    // Tickets agrupados por estado
    public function porEstado()
    {
        $ticketsPorEstado = Ticket::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->get();

        return view('reportes.tickets.estado', compact('ticketsPorEstado'));
    }

    // Tickets agrupados por usuario (quien creó el ticket)
    public function porUsuario()
    {
        // Asumiendo que tienes relación usuario_id en tickets
        $ticketsPorUsuario = Ticket::select('usuario_id', DB::raw('count(*) as total'))
            ->with('usuario') // relación en modelo Ticket
            ->groupBy('usuario_id')
            ->get();

        return view('reportes.tickets.usuario', compact('ticketsPorUsuario'));
    }

    // Tickets agrupados por soportista asignado
    public function porSoportista()
    {
        $ticketsPorSoportista = Ticket::select('soportista_id', DB::raw('count(*) as total'))
            ->with('soportista') // relación en modelo Ticket
            ->groupBy('soportista_id')
            ->get();

        return view('reportes.tickets.soportista', compact('ticketsPorSoportista'));
    }

    // Tickets agrupados por tipo (si tienes columna tipo)
    public function porTipo()
    {
        $ticketsPorTipo = Ticket::select('tipo', DB::raw('count(*) as total'))
            ->groupBy('tipo')
            ->get();

        return view('reportes.tickets.tipo', compact('ticketsPorTipo'));
    }

    // Tickets agrupados por categoría
    public function porCategoria()
    {
        $ticketsPorCategoria = Ticket::select('categoria', DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->get();

        return view('reportes.tickets.categoria', compact('ticketsPorCategoria'));
    }

    // Ver todos los tickets
    public function todos()
    {
        $tickets = Ticket::with(['usuario', 'soportista'])->latest()->paginate(30);

        return view('reportes.tickets.todos', compact('tickets'));
    }
}
