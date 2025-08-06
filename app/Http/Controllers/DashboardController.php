<?php

namespace App\Http\Controllers;
use App\Models\Ticket;
use App\Models\User;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

      
            if (auth()->user()->role ===1) {
                // Si es admin, muestra todo
                $totalUsuarios = User::where('id', '!=', $user->id)->count();
                $totalTickets = Ticket::count();
            } else if (auth()->user()->role ===3) {
                // Si no es admin, solo lo del usuario actual

         $totalTickets = Ticket::where('soportista_id', $user->id)->count();
         

            

            }else{
                // Si no es admin, solo lo del usuario actual
                $totalUsuarios = User::where('id', '!=', $user->id)->count();
                $totalTickets = Ticket::where('usuario_id', $user->id)->count();
            }
            $totalTickets = $totalTickets ?? null;
            $totalUsuarios = $totalUsuarios ?? null;
   
            return view('dashboard', compact('totalTickets', 'totalUsuarios'));
    }
}

