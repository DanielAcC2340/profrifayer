<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
    .carousel-item img {
        max-height: 400px; /* o cualquier altura deseada */
        object-fit: cover; /* recorta la imagen si es necesario */
    }
</style>

</head>
    
<body>

    <header class="bg-primary text-white p-3 text-center">
        <h1>CATALOGO TENNIS</h1>
    </header>

   <main class="container mt-4">
    @yield('content')
    @yield('carrusel')
</main>

    <footer class="bg-light text-center py-3 mt-5">
        <p>© 2025 Mi Aplicación</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
