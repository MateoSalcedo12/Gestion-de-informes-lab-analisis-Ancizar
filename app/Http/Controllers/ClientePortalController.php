<?php

namespace App\Http\Controllers;

use App\Models\Muestra;
use Illuminate\Support\Facades\Auth;

class ClientePortalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Muestras vinculadas al correo del cliente (y coincidencia por nombre).
     */
    public function panel()
    {
        $user = Auth::user();

        if (! $user->hasRole('Cliente')) {
            abort(403);
        }

        $muestras = Muestra::query()
            ->where(function ($q) use ($user) {
                $q->where('email', $user->email)
                    ->orWhere('cliente', $user->name);
            })
            ->orderByDesc('id')
            ->paginate(20);

        return view('cliente.panel', compact('muestras'));
    }
}
