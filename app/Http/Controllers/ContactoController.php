<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        $contactos = Contacto::latest()->paginate(10);
        return view('contactos.index', compact('contactos'));
    }

    public function create()
    {
        return view('contacto');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'mensaje' => 'required|string'
        ]);

        Contacto::create($request->all());

        return redirect()->route('contacto')
            ->with('success', 'Mensaje enviado correctamente.');
    }

    public function edit(Contacto $contacto)
    {
        return view('contactos.edit', compact('contacto'));
    }

    public function update(Request $request, Contacto $contacto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'mensaje' => 'required|string'
        ]);

        $contacto->update($request->all());

        return redirect()->route('contactos.index')
            ->with('success', 'Contacto actualizado correctamente.');
    }

    public function destroy(Contacto $contacto)
    {
        $contacto->delete();

        return redirect()->route('contactos.index')
            ->with('success', 'Contacto eliminado correctamente.');
    }
}