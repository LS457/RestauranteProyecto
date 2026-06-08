<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Platillo;
use App\Models\Categoria;

class PlatilloController extends Controller
{
    public function index()
    {
        $platillos = Platillo::with('categoria')->get();
        return view('platillos.index', compact('platillos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('platillos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|min:3|max:100',
            'descripcion' => 'required|min:5|max:255',
            'precio' => 'required|numeric|min:0.01',
            'categoria_id' => 'required|exists:categorias,id'
        ], [
            'nombre.required' => 'El nombre del platillo es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',

            'descripcion.required' => 'La descripción del platillo es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 5 caracteres.',
            'descripcion.max' => 'La descripción no puede tener más de 255 caracteres.',

            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'precio.min' => 'El precio debe ser mayor a 0.',

            'categoria_id.required' => 'Debe seleccionar una categoría.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
        ]);

        Platillo::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'disponible' => $request->has('disponible'),
            'categoria_id' => $request->categoria_id
        ]);

        return redirect()->route('platillos.index');
    }

    public function edit(Platillo $platillo)
    {
        $categorias = Categoria::all();
        return view('platillos.edit', compact('platillo', 'categorias'));
    }

    public function update(Request $request, Platillo $platillo)
    {
        $request->validate([
            'nombre' => 'required|min:3|max:100',
            'descripcion' => 'required|min:5|max:255',
            'precio' => 'required|numeric|min:0.01',
            'categoria_id' => 'required|exists:categorias,id'
        ], [
            'nombre.required' => 'El nombre del platillo es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',

            'descripcion.required' => 'La descripción del platillo es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 5 caracteres.',
            'descripcion.max' => 'La descripción no puede tener más de 255 caracteres.',

            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'precio.min' => 'El precio debe ser mayor a 0.',

            'categoria_id.required' => 'Debe seleccionar una categoría.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
        ]);

        $platillo->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'disponible' => $request->has('disponible'),
            'categoria_id' => $request->categoria_id
        ]);

        return redirect()->route('platillos.index');
    }

    public function destroy(Platillo $platillo)
    {
        $platillo->detalles()->delete();
        $platillo->delete();

        return redirect()->route('platillos.index');
    }

    public function cambiarDisponibilidad(Platillo $platillo)
    {
        $platillo->disponible = !$platillo->disponible;
        $platillo->save();

        return redirect()->route('platillos.index');
    }

    public function menu()
    {
        $platillos = Platillo::where('disponible', true)->get();

        return view('menu', compact('platillos'));
    }
}