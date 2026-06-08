<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orden;
use App\Models\DetalleOrden;
use App\Models\Platillo;

class OrdenController extends Controller
{
    public function index()
    {
        if(auth()->user()->role == 'cocinero')
        {
            $ordenes = Orden::with('user')
                ->orderBy('id', 'desc')
                ->get();

            $pendientes = Orden::where('estado', 'pendiente')->count();
        }
        else
        {
            $ordenes = Orden::where('user_id', auth()->id())
                ->orderBy('id', 'desc')
                ->get();

            $pendientes = 0;
        }

        return view('ordenes.index', compact('ordenes', 'pendientes'));
    }

    public function create()
    {
        $platillos = Platillo::where('disponible', true)->get();

        return view('ordenes.create', compact('platillos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cantidades' => 'required|array',
        ]);

        $total = 0;
        $hayPlatillos = false;

        foreach ($request->cantidades as $platillo_id => $cantidad)
        {
            if ($cantidad < 0)
            {
                return back()->withErrors([
                    'error' => 'No se permiten cantidades negativas.'
                ]);
            }

            if ($cantidad > 0)
            {
                $platillo = Platillo::find($platillo_id);

                if (!$platillo)
                {
                    return back()->withErrors([
                        'error' => 'Se seleccionó un platillo inválido.'
                    ]);
                }

                $hayPlatillos = true;
                $total += $platillo->precio * $cantidad;
            }
        }

        if (!$hayPlatillos)
        {
            return back()->withErrors([
                'error' => 'Debes seleccionar al menos un platillo.'
            ]);
        }

        $orden = Orden::create([
            'user_id' => auth()->id(),
            'estado' => 'pendiente',
            'total' => $total
        ]);

        foreach ($request->cantidades as $platillo_id => $cantidad)
        {
            if ($cantidad > 0)
            {
                $platillo = Platillo::find($platillo_id);

                DetalleOrden::create([
                    'orden_id' => $orden->id,
                    'platillo_id' => $platillo->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $platillo->precio,
                    'subtotal' => $platillo->precio * $cantidad
                ]);
            }
        }

        return redirect()->route('ordenes.index');
    }

    public function show(string $id)
    {
        $orden = Orden::with('detalles.platillo')->findOrFail($id);

        return view('ordenes.show', compact('orden'));
    }

    public function cambiarEstado(Orden $orden)
    {
        if ($orden->estado == 'pendiente')
        {
            $orden->estado = 'en_preparacion';
        }
        elseif ($orden->estado == 'en_preparacion')
        {
            $orden->estado = 'lista';
        }

        $orden->save();

        return redirect()->route('ordenes.index');
    }
}