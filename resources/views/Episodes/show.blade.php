
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $episode->name }} - Rick and Morty</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <div class="contenedor">

        <h1>{{ $episode->name }}</h1>

        <nav class="menu">
    <a href="{{ route('characters.index') }}">Personajes</a>
    <a href="{{ route('episodes.index') }}">Episodios</a>
    <a href="{{ route('locations.index') }}">Ubicaciones</a>

    @auth
        <a href="{{ route('lists.index') }}">Mis listas</a>
        <span>Hola, {{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Salir</button>
        </form>
    @else
        <a href="{{ route('login') }}">Ingresar</a>
        <a href="{{ route('register') }}">Registrarse</a>
    @endauth
</nav>

        <div class="detalle">

            <h2>Información del episodio</h2>

            <p>Código: {{ $episode->episode }}</p>
            <p>Fecha de emisión: {{ $episode->air_date }}</p>

            @auth
    <h2>Agregar a una lista</h2>

    @php
        $lists = \App\Models\UserList::where('user_id', auth()->id())
            ->where('type', 'episodes')
            ->get();
    @endphp

    @forelse ($lists as $list)
        <form action="{{ route('lists.items.add', $list->id) }}" method="POST">
            @csrf

            <input type="hidden" name="item_id" value="{{ $episode->id }}">

            <button type="submit">
                Agregar a {{ $list->name }}
            </button>
        </form>
    @empty
        <p>No tenés listas de episodios.</p>
        <a href="{{ route('lists.index') }}">Crear una lista</a>
    @endforelse
@endauth

            <h2>Personajes que aparecen en este episodio</h2>

            @foreach ($episode->characters as $character)
                <div class="tarjeta">

                    <a href="{{ route('characters.show', $character->id) }}">
                        {{ $character->name }}
                    </a>

                    <img src="{{ $character->image }}" alt="{{ $character->name }}" width="100">

                </div>
            @endforeach

        </div>

        <a href="{{ route('episodes.index') }}">Volver al listado de episodios</a>

    </div>

</body>
</html>

