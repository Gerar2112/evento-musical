@extends('layouts.app')

@section('content')
<!-- HERO -->
<section 
    class="detalle-hero text-white text-center d-flex align-items-center"
    style="background: linear-gradient(rgba(0,0,0,.8), rgba(0,0,0,.8)), 
           url('{{ asset($evento['imagen']) }}') center/cover no-repeat;">
    <div class="container">
        <h1 class="display-2 fw-bold">{{ $evento['titulo'] }}</h1>
        <p class="lead mb-4">Vive una experiencia musical inolvidable</p>
        <span class="badge bg-warning text-dark fs-6 px-4 py-2">
            Evento Destacado
        </span>
    </div>
</section>
<!-- CONTENIDO -->
<section class="py-5" style="background-color:#0f172a;">
    <div class="container">
        <div class="row align-items-center">
            <!-- IMAGEN -->
            <div class="col-lg-6 mb-4">
                <img src="{{ asset($evento['imagen']) }}" 
                     class="img-fluid rounded-4 shadow-lg"
                     alt="{{ $evento['titulo'] }}">
            </div>
            <!-- INFORMACIÓN -->
            <div class="col-lg-6">
                <div class="card bg-dark text-white border-0 shadow-lg p-4 rounded-4">
                    <h6 class="text-uppercase text-secondary">
                        Información del Evento
                    </h6>
                    <h3 class="mb-3">Descripción</h3>
                    <p class="text-light">
                        {{ $evento['descripcion'] }}
                    </p>
                    <hr class="border-secondary">
                    <div class="row text-center mt-4">
                        <div class="col-4">
                            <h6 class="text-secondary">Fecha</h6>
                            <p class="fw-bold">15 Junio 2026</p>
                        </div>
                        <div class="col-4">
                            <h6 class="text-secondary">Ubicación</h6>
                            <p class="fw-bold">Ciudad de México</p>
                        </div>
                        <div class="col-4">
                            <h6 class="text-secondary">Categoría</h6>
                            <p class="fw-bold">Festival Internacional</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('eventos.index') }}" 
                           class="btn btn-warning fw-bold px-4">
                            Volver a eventos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
img {
    transition: transform .4s ease, box-shadow .4s ease;
}
img:hover {
    transform: scale(1.03);
}
</style>
@endsection