@extends('layouts.app')

@section('content')

<!-- Hero Eventos -->
<section class="bg-dark text-white py-5 text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Nuestros Eventos</h1>
        <p class="lead">Explora los mejores festivales y conciertos del año.</p>
    </div>
</section>
<!-- Listado -->
<div class="row">
@forelse($eventos as $id => $evento)
<x-card
    :id="$id"
    :titulo="$evento['titulo']"
    :descripcion="$evento['descripcion']"
    :imagen="$evento['imagen']"
/>
@empty
<p>No hay eventos disponibles</p>
@endforelse
</div>
<style>
.evento-card {
    transition: transform .3s ease, box-shadow .3s ease;
}
.evento-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,.2);
}
</style>
@endsection