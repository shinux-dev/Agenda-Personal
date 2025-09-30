@extends('layouts.app')

@section('content')
<h1>Listado de Categorías</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<ul>
    @foreach($categorias as $categoria)
        <li>{{ $categoria->nombre }}</li>
    @endforeach
</ul>

<a href="{{ route('categorias.create') }}">➕ Añadir Categoría</a>
@endsection
