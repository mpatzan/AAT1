<?php

namespace App\Http\Controllers;

use App\Models\Repuesto;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function contacto()
    {
        return view('contacto');
    }

    public function productos()
    {
        // Obtener todos los repuestos activos con stock mayor a 0
        $repuestos = Repuesto::where('stock', '>', 0)
                            ->latest()
                            ->paginate(12); // 12 productos por página
        
        return view('productos', compact('repuestos'));
    }
}