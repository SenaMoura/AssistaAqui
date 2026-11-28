@use('App\Enums\TipoTitulo')

@php
    $noInicio = request()->routeIs('catalogo') && ! request()->filled('tipo') && ! request()->filled('q');
@endphp

<header class="navegacao">
    <a class="navegacao-marca" href="{{ route('catalogo') }}">
        <img src="{{ asset('img/logo-esfera.png') }}" alt="" width="36" height="36">
        <span>AssistaAqui</span>
    </a>

    <nav class="navegacao-links" aria-label="Categorias">
        <a href="{{ route('catalogo') }}" @class(['ativo' => $noInicio])>Início</a>
        @foreach (TipoTitulo::cases() as $tipo)
            <a href="{{ route('catalogo', ['tipo' => $tipo->value]) }}"
               @class(['ativo' => request('tipo') === $tipo->value])>{{ $tipo->plural() }}</a>
        @endforeach
    </nav>

    <form class="navegacao-busca" method="get" action="{{ route('catalogo') }}" role="search">
        <div class="field has-addons">
            <div class="control is-expanded">
                <input class="input" type="search" name="q" value="{{ request('q') }}"
                       maxlength="100" placeholder="Filmes, séries, animes..." aria-label="Pesquisar títulos">
            </div>
            <div class="control">
                <button class="button is-primary" type="submit">Buscar</button>
            </div>
        </div>
    </form>
</header>
