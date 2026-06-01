<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>


{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" style="padding-top:10px;padding-bottom:10px;">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            <i class="bi bi-building me-2" style="color:#C9A84C;"></i>Hotel Luxury
        </a>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <a href="#servicios" class="btn btn-outline-light btn-sm">Servicios</a>
            <a href="#habitaciones" class="btn btn-outline-light btn-sm">Habitaciones</a>
            <a href="#galeria" class="btn btn-outline-light btn-sm">Galería</a>
            <a href="#contacto" class="btn btn-outline-light btn-sm">Contacto</a>

            @auth
                <span class="text-white small">
                    Hola, <strong>{{ auth()->user()->name }}</strong>
                </span>

                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.home') }}" class="btn btn-sm btn-gold">
                        <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                    </a>
                @else
                    <a href="{{ route('reservas.index') }}" class="btn btn-sm btn-gold">
                        <i class="bi bi-calendar-check me-1"></i>Mis Reservas
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>Salir
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Ingresar</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-gold">Registrarse</a>
            @endauth
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div id="carouselHero" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/imagen8.png') }}" alt="Hotel">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/imagen9.png') }}" alt="Hotel">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/imagen10.png') }}" alt="Hotel">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/imagen11.png') }}" alt="Hotel">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/imagen12.png') }}" alt="Hotel">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselHero" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container hero-content">
        <h1 class="display-3 fw-bold">Bienvenido a Hotel Luxury</h1>
        <p class="lead fs-4">Vive una experiencia única de confort y elegancia</p>
        @guest
            <div class="mt-4 d-flex gap-3 justify-content-center">
                <a href="{{ route('login') }}" class="btn btn-gold btn-lg px-5">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-5">
                    <i class="bi bi-person-plus me-2"></i>Registrarse
                </a>
            </div>
        @else
            <div class="mt-4">
                
                @if(auth()->user()->hasRole('admin'))

                <a href="{{ route('admin.home') }}"
                class="btn btn-gold btn-lg px-5">

                    <i class="bi bi-speedometer2 me-2"></i>
                    Ir al Panel Admin

                </a>

            @else

                <a href="{{ route('reservas.index') }}"
                class="btn btn-gold btn-lg px-5">

                    <i class="bi bi-calendar-check me-2"></i>
                    Ver Mis Reservas

                </a>

            @endif
            </div>
        @endguest
    </div>
</section>

{{-- SERVICIOS --}}
<section id="servicios" class="container py-5 text-center">
    <h2 class="mb-5 fw-bold">Nuestros Servicios</h2>
    <div class="row g-4">
        @foreach ([
            ['bi-gem',      'Habitaciones Premium', 'Habitaciones de lujo con vista panorámica y confort total.'],
            ['bi-water',    'Spa & Relax',           'Servicios de bienestar para tu descanso.'],
            ['bi-cup-hot',  'Restaurante Gourmet',   'Lo mejor de la cocina internacional con chefs de alto nivel.'],
            ['bi-wifi',     'Wi-Fi Gratuito',        'Conexión de alta velocidad en todas las áreas.'],
            ['bi-stars',    'Experiencia Única',     'Atención personalizada y detalles de lujo.'],
            ['bi-p-circle', 'Parqueadero Privado',   'Estacionamiento seguro y vigilado las 24 horas.'],
        ] as [$icon, $titulo, $desc])
        <div class="col-md-4">
            <div class="card-glass p-4 h-100">
                <i class="bi {{ $icon }} mb-3" style="font-size:3rem; color:#C9A84C;"></i>
                <h5 class="fw-bold">{{ $titulo }}</h5>
                <p class="opacity-75">{{ $desc }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- HABITACIONES --}}
<section id="habitaciones" class="container py-5 text-center">
    <h2 class="mb-5 fw-bold">Nuestras Habitaciones</h2>
    <div class="row g-4">
        @foreach ([
            ['images/imagen5.png', 'Suite Deluxe',          '$300.000 / noche'],
            ['images/imagen6.png', 'Habitación Doble',      '$200.000 / noche'],
            ['images/imagen7.png', 'Habitación Individual', '$120.000 / noche'],
        ] as [$img, $nombre, $precio])
        <div class="col-md-4">
            <div class="card-glass p-3 h-100">
                <img src="{{ asset($img) }}"
                     class="img-fluid rounded mb-3"
                     style="height:220px; object-fit:cover; width:100%;">
                <h5 class="fw-bold">{{ $nombre }}</h5>
                <p class="fw-bold" style="color:#C9A84C;">{{ $precio }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- GALERÍA --}}
<section id="galeria" class="container py-5 text-center">
    <h2 class="mb-5 fw-bold">Galería</h2>
    <div class="row g-4">
        @foreach ([
            'images/imagen2.png',
            'images/imagen3.png',
            'images/imagen4.png',
        ] as $img)
        <div class="col-md-4">
            <div class="card-glass p-3 h-100">
                <img src="{{ asset($img) }}"
                     class="img-fluid rounded"
                     style="height:220px; object-fit:cover; width:100%;">
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- OPINIONES --}}
<section class="container py-5 text-center">
    <h2 class="mb-5 fw-bold">Opiniones de Clientes</h2>
    <div class="row g-4">
        @foreach ([
            ['"Increíble servicio, todo muy elegante."', 'Juan Pérez'],
            ['"Las habitaciones son espectaculares."',   'María López'],
            ['"Volvería sin dudarlo."',                  'Carlos Gómez'],
        ] as [$opinion, $nombre])
        <div class="col-md-4">
            <div class="card-glass p-4">
                <i class="bi bi-quote fs-1 mb-2" style="color:#C9A84C;"></i>
                <p>{{ $opinion }}</p>
                <h6 class="fw-bold" style="color:#C9A84C;">— {{ $nombre }}</h6>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- CONTACTO --}}
<section id="contacto" class="container py-5 text-center">
    <h2 class="mb-5 fw-bold">¿Necesitas Ayuda?</h2>
    <div class="row g-4 mb-4">
        @foreach ([
            ['bi-geo-alt',   'Ubicación',  'Ibagué, Tolima - Colombia'],
            ['bi-telephone', 'Teléfono',   '+57 317 374 9727'],
            ['bi-envelope',  'Correo',     'hotel@luxury.com'],
        ] as [$icon, $titulo, $valor])
        <div class="col-md-4">
            <div class="card-glass p-4 h-100">
                <i class="bi {{ $icon }} mb-3" style="font-size:2.5rem; color:#C9A84C;"></i>
                <h5 class="fw-bold">{{ $titulo }}</h5>
                <p>{{ $valor }}</p>
            </div>
        </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center gap-3">
        <a href="#" class="btn btn-gold btn-lg px-4">
            <i class="bi bi-headset me-2"></i>Contactar Soporte
        </a>
        <a href="#" class="btn btn-outline-light btn-lg px-4">
            <i class="bi bi-file-earmark-bar-graph me-2"></i>Generar Reporte
        </a>
    </div>
</section>

    {{-- WIDGET LOGS --}}
    <div id="log-widget" ...> ... </div>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2026 Hotel Luxury — Todos los derechos reservados</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>