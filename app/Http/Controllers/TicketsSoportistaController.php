<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket; // Asegúrate de tener este modelo
use Carbon\Carbon;

class TicketsSoportistaController extends Controller
{
    // Ver todos los tickets asignados al soportista autenticado
  

    public function index()
    {
        $tickets = Ticket::where('soportista_id', auth()->id())
        ->where('estado', '!=', 'Finalizado')
        ->latest()
        ->get();
        // Definimos límites por categoría
        $limitesHoras = [
            'bajo' => 48,
            'medio' => 24,
            'alta' => 6,
        ];
    
        foreach ($tickets as $ticket) {
            $categoria = strtolower($ticket->categoria ?? 'sin');
    
            $horas = Carbon::parse($ticket->created_at)->diffInHours(now());
            $limite = $limitesHoras[$categoria] ?? 999;
    
            $ticket->vencido = $horas > $limite;
            $ticket->horas_transcurridas = $horas;
        }
        return view('tickets.soportista.index', compact('tickets'));
    }
    
    // Mostrar un ticket específico
    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);

        return view('tickets.soportista.show', compact('ticket'));
    }
    public function bitacora()
{
    // Tickets finalizados por el soportista actual
    $tickets = Ticket::where('soportista_id', auth()->id())
        ->where('estado', 'Finalizado')
        ->latest()
        ->get();

    return view('tickets.soportista.bitacora', compact('tickets'));
}
    public function updateCategoria(Request $request, $id)
    {
        // Validar que la categoría sea una de las opciones permitidas
        $request->validate([
            'categoria' => 'required|in:bajo,medio,alta',
                       

        ]);

        // Buscar el ticket o fallar si no existe
        $ticket = Ticket::findOrFail($id);

        // Actualizar la categoría
        $ticket->categoria = $request->categoria;
          $ticket->estado = $request->estado;
          
        $ticket->save();

        // Redirigir a la vista detalle con mensaje de éxito
        return redirect()->route('tickets.soportista.show', $ticket->id)
                         ->with('success', 'Categoría actualizada correctamente');
    }
    // Agregar seguimiento, cambiar estado, etc., se pueden agregar aquí según necesidad
}
