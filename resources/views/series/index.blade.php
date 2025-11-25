@extends('layouts.app')

@section('content')
<div class="index-container">
    <h1>Series</h1>
    <a href="{{ route('series.create') }}" class="btn-add">Agregar Nueva Serie</a>

    <table class="table-movies">
        <thead>
            <tr>
                <th>Título</th>
                <th>Director</th>
                <th>Temporadas</th>
                <th>Año</th>
                <th>Género</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($series as $serie)
            <tr>
                <td>{{ $serie->title }}</td>
                <td>{{ $serie->director }}</td>
                <td>{{ $serie->seasons }}</td>
                <td>{{ $serie->year }}</td>
                <td>{{ $serie->genre }}</td>
                <td class="actions">
                    <a href="{{ route('series.show', $serie->id) }}" class="btn-view">Ver</a>
                    <a href="{{ route('series.edit', $serie->id) }}" class="btn-edit">Editar</a>
                    <form action="{{ route('series.destroy', $serie->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Seguro que quieres eliminar esta serie?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
body {
    background: #111;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.index-container {
    max-width: 1000px;
    margin: 40px auto;
    background: #1c1c1c;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.7);
}

h1 {
    text-align: center;
    color: #E50914;
    margin-bottom: 20px;
}

.btn-add {
    display: inline-block;
    background: #E50914;
    color: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    margin-bottom: 20px;
    transition: background 0.3s ease;
}

.btn-add:hover {
    background: #f40612;
}

.table-movies {
    width: 100%;
    border-collapse: collapse;
}

.table-movies th, .table-movies td {
    padding: 12px 15px;
    text-align: left;
}

.table-movies thead {
    background: #333;
}

.table-movies thead th {
    color: #fff;
}

.table-movies tbody tr {
    background: #222;
    transition: background 0.3s ease;
}

.table-movies tbody tr:hover {
    background: #333;
}

.actions a, .actions button {
    margin-right: 5px;
    padding: 6px 10px;
    border: none;
    border-radius: 8px;
    font-size: 0.9em;
    cursor: pointer;
    text-decoration: none;
    color: #fff;
    transition: background 0.3s ease;
}

.btn-view { background: #3498db; }
.btn-view:hover { background: #2980b9; }

.btn-edit { background: #f39c12; }
.btn-edit:hover { background: #e67e22; }

.btn-delete { background: #E50914; }
.btn-delete:hover { background: #f40612; }
</style>
@endsection
