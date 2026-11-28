@props(['episodio', 'atual'])

<a href="{{ route('assistir', [$episodio->titulo_id, $episodio]) }}"
   @class(['card-episodio', 'atual' => $atual])
   @if ($atual) aria-current="page" @endif>
    <span class="card-episodio-imagem">
        <img src="{{ $episodio->miniatura_url }}" alt="" loading="lazy">
        @if ($atual)
            <span class="tag is-primary">Assistindo</span>
        @endif
    </span>
    <span class="card-episodio-nome">{{ $episodio->numero }}. {{ $episodio->nome }}</span>
    <span class="card-episodio-duracao">{{ $episodio->duracao_min }} min</span>
</a>
