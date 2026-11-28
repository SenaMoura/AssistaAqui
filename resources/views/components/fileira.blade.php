@props(['nome', 'titulos'])

<section class="fileira">
    <h2 class="fileira-nome">{{ $nome }}</h2>
    <div class="trilho">
        @foreach ($titulos as $titulo)
            <x-card-titulo :titulo="$titulo" />
        @endforeach
    </div>
</section>
