<?php

namespace App\Http\Controllers;
use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Seguimiento;

use Illuminate\Support\Facades\Auth;
class TicketController extends Controller
{
    public function index()
    {
        // Mostrar los tickets del usuario autenticado
        $user = auth()->user();
        if (auth()->user()->role ===1) {
            $tickets = Ticket::latest()->get();
        } else {
            $tickets = Ticket::where('usuario_id', $user->id)->latest()->get();
        }
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
       
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'cedula' => 'required|string|max:20',
            'departamento' => 'required|string|max:100',
            'contacto' => 'required|string|max:20',
            'correo' => 'required|email',
            'tipo' => 'required|in:Redes,Software,Hardware',
            'descripcion' => 'required|string',
            'evidencia' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('evidencia')) {
            $data['evidencia'] = $request->file('evidencia')->store('evidencias', 'public');
        }

        $data['usuario_id'] = Auth::id();

        Ticket::create($data);

        return redirect()->route('tickets.index')->with('success', 'El ticket se ha creado correctamente.');
    }

    public function show($id)
    {
        $ticket = Ticket::with(['soportista', 'seguimientos.soportista'])->findOrFail($id);

        if ($ticket->usuario_id !== Auth::id()) {
            abort(403); // Prohibido
        }

        return view('tickets.show', compact('ticket'));
    }
    public function mostrarAsignacion($ticketId)
{
    $ticket = Ticket::findOrFail($ticketId);
    $soportistas = User::whereIn('role_id', [1, 3])->get();
   
    return view('tickets.asignar', compact('ticket', 'soportistas'));
}

public function asignarSoportista(Request $request, $ticketId)
{
    $request->validate([
        'soportista_id' => 'required|exists:users,id',
    ]);

    $ticket = Ticket::findOrFail($ticketId);
    $ticket->soportista_id = $request->input('soportista_id');
    $ticket->save();
    return redirect()->route('tickets.index')->with('success', 'Soportista asignado correctamente.');

}
}
