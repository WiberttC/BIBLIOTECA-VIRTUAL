<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role?->nombre;

        $data = [
            'totalLibros' => Libro::count(),
            'totalUsuarios' => User::count(),
            'prestamosActivos' => Prestamo::where('estado', 'aprobado')->count(),
            'prestamosRetrasados' => Prestamo::where('estado', 'retrasado')->count(),
        ];

        if ($role === 'ESTUDIANTE') {
            $data['misPrestamos'] = Prestamo::where('user_id', $user->id)
                ->with('libro')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', $data);
    }
}
