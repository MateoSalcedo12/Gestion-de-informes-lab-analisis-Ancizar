<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminClienteController extends Controller
{
    /**
     * RF1: consultar clientes registrados (rol Cliente).
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $clientes = User::role('Cliente')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%');
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.clientes.index', compact('clientes', 'q'));
    }
}
