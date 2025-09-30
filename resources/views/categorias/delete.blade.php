@extends('layouts.app')

@section('content')
<h1>Eliminar Categorías</h1>

<ul>
    @foreach($categorias as $categoria)
        <li>
            {{ $categoria->nombre }}
            <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar esta categoría?')">🗑️ Eliminar</button>
            </form>
        </li>
    @endforeach
</ul>
@endsection
