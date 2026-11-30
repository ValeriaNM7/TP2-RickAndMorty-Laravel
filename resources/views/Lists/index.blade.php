<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis listas</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <h1>Mis listas</h1>

    <a href="{{ route('characters.index') }}">Volver al explorador</a>

    <h2>Crear lista</h2>

    <form action="{{ route('lists.store') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Nombre de la lista" maxlength="100" required>

        <select name="type" required>
            <option value="characters">Personajes</option>
            <option value="episodes">Episodios</option>
        </select>

        <button type="submit">Crear lista</button>
    </form>

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <h2>Listas creadas</h2>

   @forelse ($lists as $list)
    <div>
        <h3>
            <a href="{{ route('lists.show', $list->id) }}">
                {{ $list->name }}
            </a>
        </h3>

        <p>{{ $list->type == 'characters' ? 'Personajes' : 'Episodios' }}</p>

        <form action="{{ route('lists.destroy', $list->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit" onclick="return confirm('¿Eliminar lista?')">
                Eliminar
            </button>
        </form>
    </div>
@empty
    <p>Todavía no tenés listas creadas.</p>
@endforelse

</body>
</html>