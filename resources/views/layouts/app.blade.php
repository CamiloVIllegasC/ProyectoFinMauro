<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies & Series App</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; margin: 0; padding: 0;}
        header { background-color: #333; color: #fff; padding: 15px;}
        nav a { color: #fff; margin-right: 15px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { padding: 20px; }
        table { width: 100%; border-collapse: collapse; background-color: #fff; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #555; color: #fff; }
        tr:hover { background-color: #f5f5f5; }
        form { display: inline; }
        button { background-color: #d9534f; color: #fff; border: none; padding: 5px 10px; cursor: pointer; }
        button:hover { background-color: #c9302c; }
        input, textarea { width: 100%; padding: 5px; margin-bottom: 10px; }
        h1 { color: #333; }
        a.button { background-color: #5bc0de; color: #fff; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        a.button:hover { background-color: #31b0d5; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ url('/') }}">Inicio</a>
            <a href="{{ route('movies.index') }}">Películas</a>
            <a href="{{ route('series.index') }}">Series</a>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
