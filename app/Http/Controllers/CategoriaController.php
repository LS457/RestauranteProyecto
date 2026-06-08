<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required|max:100',
            'descripcion' => 'required|max:255',
        ], [
            'categoria.required' => 'El nombre de la categoría es obligatorio.',
            'categoria.max' => 'La categoría no puede tener más de 100 caracteres.',

            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción no puede tener más de 255 caracteres.',
        ]);

        Categoria::create([
            'categoria' => $request->categoria,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('categorias.edit', compact('categoria'));
    }

   public function update(Request $request, string $id)
{
    $request->validate([
        'categoria' => 'required|min:3|max:100',
        'descripcion' => 'required|min:5|max:255'
    ], [
        'categoria.required' => 'El nombre de la categoría es obligatorio.',
        'categoria.min' => 'La categoría debe tener al menos 3 caracteres.',
        'descripcion.required' => 'La descripción es obligatoria.',
        'descripcion.min' => 'La descripción debe tener al menos 5 caracteres.'
    ]);

    $categoria = Categoria::findOrFail($id);

    $categoria->update([
        'categoria' => $request->categoria,
        'descripcion' => $request->descripcion
    ]);

    return redirect()->route('categorias.index')
        ->with('success', 'Categoría actualizada correctamente.');
}

    public function destroy(string $id)
    {
        //
    }
}