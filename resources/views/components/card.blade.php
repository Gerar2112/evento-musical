@props(['titulo', 'imagen', 'descripcion', 'id'])

<div class="col-md-4 mb-4">

    <div class="card h-100 shadow-lg border-0 bg-dark text-white">

        <img
            src="{{ asset($imagen) }}"
            class="card-img-top"
            alt="{{ $titulo }}"
            style="height:300px; object-fit:contain; background:#0f172a; padding:10px;"
        >
        <div class="card-body d-flex flex-column text-center">
            <h5 class="card-title fw-bold text-white">
                {{ $titulo }}
            </h5>
            <p class="card-text text-light">
                {{ $descripcion }}
            </p>
            <a
                href="{{ route('eventos.show', $id) }}"
                class="btn btn-outline-light mt-auto"
            >
                Ver más
            </a>
        </div>
    </div>
</div>