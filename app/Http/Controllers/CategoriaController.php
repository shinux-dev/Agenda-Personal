<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        Categoria::create([
            'nombre' => $request->nombre,
        ]);

        return redirect()->route('contactos-index.blade')->with('success', 'Categoría creada exitosamente.');
    }

    public function editList()
    {
        // Lógica para listar categorías editables
        return view('categorias.edit_list');
    }

    public function deleteList()
    {
        // Lógica para listar categorías eliminables
        return view('categorias.delete_list');
    }
}