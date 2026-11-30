<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $list->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <a href="{{ route('lists.index') }}">Volver a mis listas</a>

    <h1>{{ $list->name }}</h1>

    <h2>Cambiar nombre</h2>

    <form action="{{ route('lists.update', $list->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $list->name }}" maxlength="100" required>

        <button type="submit">Guardar</button>
    </form>

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

 @if ($list->type == 'characters')

    <h2>Personajes</h2>

    @forelse ($list->characters as $character)
        <div>
            <a href="{{ route('characters.show', $character->id) }}">
                {{ $character->name }}
            </a>

            <form action="{{ route('lists.items.remove', [$list->id, $character->id]) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">Quitar</button>
            </form>
        </div>
    @empty
        <p>No hay personajes en esta lista.</p>
    @endforelse

@else

    <h2>Episodios</h2>

    @forelse ($list->episodes as $episode)
        <div>
            <a href="{{ route('episodes.show', $episode->id) }}">
                {{ $episode->name }}
            </a>

            <form action="{{ route('lists.items.remove', [$list->id, $episode->id]) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">Quitar</button>
            </form>
        </div>
    @empty
        <p>No hay episodios en esta lista.</p>
    @endforelse

@endif

</body>
</html>