<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contactos</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fa;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.2s;
            cursor: pointer;
            margin-right: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-green {
            background-color: #28a745;
        }

        .btn-green:hover {
            background-color: #218838;
        }

        .btn-yellow {
            background-color: #ffc107;
        }

        .btn-yellow:hover {
            background-color: #e0a800;
        }

        .btn-red {
            background-color: #dc3545;
        }

        .btn-red:hover {
            background-color: #c82333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        th {
            background-color: #2c3e50;
            color: #fff;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        td {
            color: #495057;
        }

        .no-data {
            text-align: center;
            color: #6c757d;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lista de Contactos</h1>

        @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
        @endif

        <div style="margin-bottom: 20px;">
            <a href="{{ route('contactos.create') }}" class="btn btn-green">Agregar Contacto</a>
            @if(Route::has('categorias.create'))
            <a href="{{ route('categorias.create') }}" class="btn btn-green">Añadir Categoría</a>
            @endif
            <a href="{{ route('categorias.edit.list') }}" class="btn btn-yellow">Editar Categorías</a>
            <a href="{{ route('categorias.delete.list') }}" class="btn btn-red">Eliminar Categorías</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contactos as $contacto)
                <tr>
                    <td>{{ $contacto->nombre }}</td>
                    <td>{{ $contacto->telefono }}</td>
                    <td>{{ $contacto->email }}</td>
                    <td>{{ $contacto->categoria ? $contacto->categoria->nombre : 'Sin categoría' }}</td>
                    <td>
                        <a href="{{ route('contactos.edit', $contacto) }}" class="btn btn-yellow">Modificar</a>
                        <form action="{{ route('contactos.destroy', $contacto) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-red" onclick="return confirm('¿Estás seguro que quieres eliminar este contacto?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="no-data">No hay contactos aún.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>