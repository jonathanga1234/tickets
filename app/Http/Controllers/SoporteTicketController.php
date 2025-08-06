<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class SoporteTicketController extends Controller
{
    public function index()
    {
        

        $tickets = Ticket::with('usuario')->latest()->get();
        return view('soporte.tickets.index', compact('tickets'));
    }
}

