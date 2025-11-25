@extends('layouts.app')

@section('content')
<div class="form-container">
    <h1>Editar Película</h1>

    <form action="{{ route('movies.update', $movie->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Título</label>
            <input type="text" name="title" value="{{ $movie->title }}" required>
        </div>

        <div class="form-group">
            <label>Director</label>
            <input type="text" name="director" value="{{ $movie->director }}">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Año</label>
                <input type="number" name="year" value="{{ $movie->year }}">
            </div>
            <div class="form-group">
                <label>Duración (min)</label>
                <input type="number" name="duration" value="{{ $movie->duration }}">
            </div>
        </div>

        <div class="form-group">
            <label>Género</label>
            <input type="text" name="genre" value="{{ $movie->genre }}">
        </div>

        <div class="form-group">
            <label>Clasificación</label>
            <input type="text" name="classification" value="{{ $movie->classification }}">
        </div>

        <div class="form-group">
            <label>Sinopsis</label>
            <textarea name="synopsis">{{ $movie->synopsis }}</textarea>
        </div>

        <div class="form-group">
            <label>Reparto</label>
            <input type="text" name="cast" value="{{ $movie->cast }}">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Rating</label>
                <input type="number" step="0.1" name="rating" value="{{ $movie->rating }}">
            </div>
            <div class="form-group">
                <label>Estado</label>
                <input type="text" name="status" value="{{ $movie->status }}">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Actualizar</button>
            <a href="{{ route('movies.index') }}" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>

<style>
/* Reutilizamos el mismo estilo del formulario de series */
body {
    background: #111;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.form-container {
    background: #1c1c1c;
    padding: 30px 40px;
    border-radius: 15px;
    max-width: 700px;
    margin: 40px auto;
    box-shadow: 0 10px 30px rgba(0,0,0,0.7);
}

.form-container h1 {
    text-align: center;
    color: #E50914;
    margin-bottom: 25px;
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

.form-row {
    display: flex;
    gap: 20px;
}

.form-row .form-group {
    flex: 1;
}

label {
    margin-bottom: 5px;
    color: #f1f1f1;
    font-weight: 500;
}

input[type="text"],
input[type="number"],
textarea {
    padding: 8px 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    font-size: 1em;
    background: #333;
    color: #fff;
}

textarea {
    min-height: 80px;
    resize: vertical;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.btn-submit {
    padding: 12px 25px;
    background: #E50914;
    border: none;
    border-radius: 10px;
    color: #fff;
    cursor: pointer;
    transition: background 0.3s ease;
}

.btn-submit:hover {
    background: #f40612;
}

.btn-cancel {
    padding: 12px 25px;
    background: #555;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    text-align: center;
    transition: background 0.3s ease;
}

.btn-cancel:hover {
    background: #777;
}
</style>
@endsection
