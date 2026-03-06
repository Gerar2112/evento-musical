<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos Musicales</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        /* permite que el footer quede abajo */
        main {
            flex: 1;
        }
        /* NAVBAR */
        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(8px);
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: 1px;
        }
        .nav-link {
            position: relative;
            transition: color .3s ease;
        }
        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0%;
            height: 2px;
            background: #facc15;
            transition: width .3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        /* HERO */
        .hero-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            background:
                linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.75)),
                url('{{ asset("images/home/concierto.jpg") }}') center center / cover no-repeat;
        }
        /* FOOTER */
        footer {
            background: #020617;
        }
        footer small {
            color: #94a3b8;
        }
        /* ANIMACIÓN SUAVE */
        body {
            opacity: 0;
            animation: fadeIn .6s ease forwards;
        }
        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
        /* MEJORAS VISUALES DE CARDS */
        .card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: .35s;
            background: #1e293b;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0,0,0,.45);
        }
        /* IMÁGENES DE LAS CARDS */
        .card img {
            width: 100%;
            height: 360px;
            object-fit: contain;
            background: #0f172a;
            padding: 10px;
        }
        /* TEXTO DE CARD */
        .card-body {
            padding: 16px;
        }
        .card-body h5 {
            font-weight: 600;
            margin: 0;
        }
        /* TÍTULOS DE SECCIÓN */
        .section-title {
            font-weight: 700;
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                Eventos Musicales
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('eventos.index') }}">Eventos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('artistas.index') }}">Artistas</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- CONTENIDO DINÁMICO -->
    <main>
        @yield('content')
    </main>
    <!-- FOOTER -->
    <footer class="text-white text-center py-4">
        <div class="container">
            <p class="fw-bold mb-1">
                Eventos Musicales
            </p>
            <small>
                Proyecto desarrollado en Laravel • © {{ date('Y') }}
            </small>
        </div>
    </footer>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>