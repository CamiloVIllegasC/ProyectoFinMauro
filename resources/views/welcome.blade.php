@extends('layouts.app')

@section('content')
<div class="welcome-container">
    <h1>🎬 Bienvenido a la App de Películas y Series 🖥️</h1>
    <p>Encuentra lo que buscas: Organiza tu lista de películas y series fácil y rápidamente, para que siempre sepas qué ver después.</p>

    <div class="dashboard">
        <div class="card-container">
            <h2>Películas</h2>
            <div class="cards">
                @foreach($movies as $movie)
                <div class="card">
                    <h3>{{ $movie->title }}</h3>
                    <p><strong>Año:</strong> {{ $movie->year }}</p>
                    <p><strong>Género:</strong> {{ $movie->genre }}</p>
                    <a href="{{ route('movies.show', $movie->id) }}" class="card-button">Ver Detalle</a>
                </div>
                @endforeach
            </div>
            <a href="{{ route('movies.index') }}" class="button">Ver Todas las Películas</a>
        </div>

        <div class="card-container">
            <h2>Series</h2>
            <div class="cards">
                @foreach($series as $serie)
                <div class="card">
                    <h3>{{ $serie->title }}</h3>
                    <p><strong>Temporadas:</strong> {{ $serie->seasons }}</p>
                    <p><strong>Género:</strong> {{ $serie->genre }}</p>
                    <a href="{{ route('series.show', $serie->id) }}" class="card-button">Ver Detalle</a>
                </div>
                @endforeach
            </div>
            <a href="{{ route('series.index') }}" class="button">Ver Todas las Series</a>
        </div>
    </div>
</div>

<style>
/* Fondo tipo Netflix */
body {
    background: url('https://images.unsplash.com/photo-1605462863863-0d0b0e3d1b70?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxfDB8MXxyYW5kb218MHx8Y2luZW1hfHx8fHx8MTY5OTI2MjAyOQ&ixlib=rb-4.0.3&q=80&w=1920') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #fff;
}

.welcome-container {
    text-align: center;
    padding: 50px 20px;
    background: rgba(0, 0, 0, 0.7); /* capa oscura para resaltar el texto */
    border-radius: 15px;
    margin: 30px auto;
    max-width: 1200px;
}

.welcome-container h1 {
    font-size: 3em;
    color: #E50914; /* rojo Netflix */
    margin-bottom: 15px;
    text-shadow: 2px 2px 4px #000;
}

.welcome-container p {
    font-size: 1.2em;
    color: #f1f1f1;
    margin-bottom: 40px;
}

.dashboard {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    gap: 40px;
}

.card-container {
    width: 45%;
    background: #1c1c1c; /* gris oscuro sólido */
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.7);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.8);
}

.card-container h2 {
    color: #E50914;
    margin-bottom: 20px;
}

.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.card {
    background: #333; /* tarjeta gris oscuro */
    border-radius: 12px;
    padding: 15px;
    width: 140px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.6);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(229,9,20,0.7);
}

.card h3 {
    font-size: 1em;
    margin-bottom: 5px;
    color: #fff;
}

.card p {
    font-size: 0.85em;
    margin: 2px 0;
    color: #ccc;
}

.card-button {
    display: block;
    margin-top: 10px;
    text-decoration: none;
    font-size: 0.85em;
    color: #fff;
    background-color: #E50914;
    padding: 6px 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
    text-align: center;
}

.card-button:hover {
    background-color: #f40612;
}

.button {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 25px;
    background: #E50914;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    transition: background 0.3s ease;
}

.button:hover {
    background: #f40612;
}
</style>
@endsection
