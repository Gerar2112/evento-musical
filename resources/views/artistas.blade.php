@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h1 class="text-center text-white mb-5">
        Artistas
    </h1>
    <div class="row g-4">
        @foreach($artistas as $id => $artista)

            <x-card
                :titulo="$artista['nombre']"
                descripcion="Artista invitado al evento."
                :imagen="$artista['imagen']"
                :id="$id"
            />
        @endforeach
    </div>
</div>
@endsection