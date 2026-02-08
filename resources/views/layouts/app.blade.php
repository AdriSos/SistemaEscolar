<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema V3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">ESCUELA DIGITAL V3</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ url('/configuracion') }}">Configuración</a>
            </div>
        </div>
    </nav>
    <div class="container"> @yield('content') </div>
</body>
</html>
