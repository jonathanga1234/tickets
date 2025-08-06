<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeguimientoController extends Controller
{
    public function store(Request $request, $ticket_id)
    {
        $ticket = Ticket::findOrFail($ticket_id);

        // Validar si el usuario es un soportista (puedes usar middleware o validación de roles aquí)
        if (!Auth::user()->es_soportista) {
            abort(403);
        }

        $request->validate([
            'comentario' => 'required|string',
        ]);

        Seguimiento::create([
            'ticket_id' => $ticket->id,
            'soportista_id' => Auth::id(),
            'comentario' => $request->comentario,
        ]);

        // Cambiar estado si está en pendiente
        if ($ticket->estado === 'Pendiente') {
            $ticket->estado = 'En Proceso';
            $ticket->soportista_id = Auth::id();
            $ticket->save();
        }

        return back()->with('success', 'Se ha agregado el seguimiento al ticket.');
    }
}
