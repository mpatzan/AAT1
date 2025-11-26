<?php

namespace App\Http\Controllers;

use App\Models\Repuesto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RepuestoController extends Controller
{
    public function index()
    {
        $repuestos = Repuesto::latest()->paginate(10);
        return view('repuestos.index', compact('repuestos'));
    }

    public function create()
    {
        return view('repuestos.form', ['repuesto' => new Repuesto()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'fecha_registro' => 'required|date',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('repuestos', 'public');
        }

        Repuesto::create($data);

        return redirect()->route('repuestos.index')
            ->with('success', 'Repuesto creado correctamente.');
    }

    public function show(Repuesto $repuesto)
    {
        return view('repuestos.show', compact('repuesto'));
    }

    public function edit(Repuesto $repuesto)
    {
        return view('repuestos.form', compact('repuesto'));
    }

    public function update(Request $request, Repuesto $repuesto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'fecha_registro' => 'required|date',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($repuesto->imagen) {
                Storage::disk('public')->delete($repuesto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('repuestos', 'public');
        }

        $repuesto->update($data);

        return redirect()->route('repuestos.index')
            ->with('success', 'Repuesto actualizado correctamente.');
    }

    public function destroy(Repuesto $repuesto)
    {
        if ($repuesto->imagen) {
            Storage::disk('public')->delete($repuesto->imagen);
        }
        
        $repuesto->delete();

        return redirect()->route('repuestos.index')
            ->with('success', 'Repuesto eliminado correctamente.');
    }
}