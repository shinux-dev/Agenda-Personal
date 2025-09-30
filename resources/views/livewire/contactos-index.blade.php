<div class="container">
    <h1>Lista de Contactos</h1>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="search-form">
        <input wire:model.live="search" type="text" placeholder="Buscar por nombre..." value="{{ $search ?? '' }}">
        <button type="button" disabled>Buscar</button>
    </div>

    <a href="{{ route('contactos.create') }}" class="btn btn-green">Agregar Contacto</a>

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
                    <td><a href="https://wa.me/+54{{ str_replace([' ', '-', '(', ')'], '', $contacto->telefono) }}" target="_blank">{{ $contacto->telefono }}</a></td>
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
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fa; color: #333; margin: 0; padding: 0; }
        .container { width: 90%; max-width: 1200px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); }
        /* [Resto del CSS que me diste] */
    </style>
</div>