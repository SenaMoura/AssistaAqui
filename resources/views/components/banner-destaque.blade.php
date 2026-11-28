@props(['titulo'])

<section class="destaque" aria-labelledby="destaque-nome">
    <img class="destaque-imagem" src="{{ $titulo->banner_url ?? $titulo->capa_url }}" alt="">

    <div class="destaque-conteudo">
        <h1 id="destaque-nome" class="destaque-nome">{{ $titulo->nome }}</h1>
        <x-info-titulo :titulo="$titulo" />
        <p class="destaque-sinopse">{{ $titulo->sinopse }}</p>
        <a class="button is-primary is-medium" href="{{ route('assistir', $titulo) }}">▶&nbsp; Assistir</a>
    </div>
</section>
