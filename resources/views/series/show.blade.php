@extends('layouts.app')

@section('content')
<div class="show-container">
    <h1>{{ $serie->title }}</h1>

    <div class="show-card">
        <p><strong>Director:</strong> {{ $serie->director }}</p>
        <p><strong>Temporadas:</strong> {{ $serie->seasons }}</p>
        <p><strong>Año:</strong> {{ $serie->year }}</p>
        <p><strong>Género:</strong> {{ $serie->genre }}</p>
        <p><strong>Sinopsis:</strong> {{ $serie->synopsis }}</p>
        <p><strong>Reparto:</strong> {{ $serie->cast }}</p>
        <p><strong>Rating:</strong> {{ $serie->rating }}</p>
        <p><strong>Estado:</strong> {{ $serie->status }}</p>
    </div>

    <a href="{{ route('series.index') }}" class="btn-back">Volver al listado de series</a>
</div>

<style>
body {
    background: #111;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.show-container {
    max-width: 700px;
    margin: 40px auto;
    text-align: center;
}

.show-container h1 {
    color: #E50914;
    margin-bottom: 25px;
}

.show-card {
    background: #1c1c1c;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.7);
    text-align: left;
    margin-bottom: 20px;
}

.show-card p {
    margin: 8px 0;
    font-size: 1em;
}

.show-card strong {
    color: #f1c40f;
}

.btn-back {
    display: inline-block;
    padding: 12px 25px;
    background: #E50914;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    transition: background 0.3s ease;
}

.btn-back:hover {
    background: #f40612;
}
</style>
@endsection
