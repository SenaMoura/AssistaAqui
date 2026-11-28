@props(['titulo'])

<p class="info-titulo">
    <span class="classificacao" title="Classificação indicativa">{{ $titulo->classificacao }}</span>
    <span>{{ $titulo->ano }}</span>
    <span>{{ $titulo->tipo->rotulo() }}</span>
    {{ $slot }}
</p>
