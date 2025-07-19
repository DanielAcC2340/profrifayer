<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Mi Aplicación')</title>
    @vite('resources/css/app.css')
</head>
<body>
    <header>
        <h1>Mi Aplicación</h1>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>© 2025 Mi Aplicación</p>
    </footer>

    @vite('resources/js/app.js')
</body>
</html>
