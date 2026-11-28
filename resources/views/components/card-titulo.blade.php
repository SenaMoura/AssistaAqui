@props(['titulo'])

<a class="card-titulo" href="{{ route('assistir', $titulo) }}">
    <img class="card-titulo-capa" src="{{ $titulo->capa_url }}" alt="" loading="lazy">
    <span class="card-titulo-nome">{{ $titulo->nome }}</span>
    <span class="card-titulo-info" aria-hidden="true">
        <span class="card-titulo-play">▶</span>
        {{ $titulo->ano }} · {{ $titulo->tipo->rotulo() }}
    </span>
</a>
