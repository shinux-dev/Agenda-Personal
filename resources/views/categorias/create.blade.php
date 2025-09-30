@extends('layouts.app')

@section('content')
<h1>Añadir Categoría</h1>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre de la categoría" required>
    <button type="submit">Guardar</button>
</form>
@endsection
