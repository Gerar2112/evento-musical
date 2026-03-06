@extends('layouts.app')

@section('content')

<section class="hero-section d-flex align-items-center text-white text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">
            Eventos Musicales 2026
        </h1>
        <p class="lead mt-3">
            Descubre los mejores conciertos, festivales y artistas del momento.
        </p>
        <div class="mt-4">
            <x-boton
                route="eventos.index"
                tipo="btn-primary"
                texto="Explorar Eventos"
                extra="me-2"
            />
            <x-boton
                route="artistas.index"
                tipo="btn-outline-light"
                texto="Ver Artistas"
                extra=""
            />
        </div>
    </div>
</section>
@endsection