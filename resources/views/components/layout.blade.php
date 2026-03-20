<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">DC Universe</a>
            <div>
                <a href="{{ route('heroes.index') }}" class="nav-link d-inline text-light">Eroi</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        {{ $slot }}
    </main>

</body>
</html>
