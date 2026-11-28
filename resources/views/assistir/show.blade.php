@extends('layouts.app')

@section('titulo', $titulo->nome)

@section('conteudo')
    <div class="assistir">
        <a class="button botao-translucido botao-voltar" href="{{ route('catalogo') }}">← Início</a>

        <div class="player">
            <video controls preload="metadata" poster="{{ $episodio->miniatura_url }}" src="{{ $episodio->video_url }}">
                Seu navegador não consegue reproduzir este vídeo.
            </video>
        </div>

        <section class="assistir-sobre">
            <h1 class="title is-2 assistir-nome">{{ $titulo->nome }}</h1>
            @if ($temEpisodios)
                <p class="subtitle is-5">T{{ $episodio->temporada }}:E{{ $episodio->numero }} · {{ $episodio->nome }}</p>
            @endif
            <x-info-titulo :titulo="$titulo">
                <span>{{ $episodio->duracao_min }} min</span>
            </x-info-titulo>
            <p class="assistir-sinopse">{{ $titulo->sinopse }}</p>
        </section>

        @if ($temEpisodios)
            <section id="episodios" class="episodios">
                <h2 class="fileira-nome">Episódios</h2>

                @if ($temporadas->count() > 1)
                    <div class="tabs abas-temporada">
                        <ul>
                            @foreach ($temporadas as $temporada)
                                <li @class(['is-active' => $temporada === $temporadaAberta])>
                                    <a href="{{ route('assistir', [$titulo, $episodio, 'temporada' => $temporada]) }}#episodios">Temporada {{ $temporada }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="trilho">
                    @foreach ($episodiosDaTemporada as $episodioDaLista)
                        <x-card-episodio :episodio="$episodioDaLista" :atual="$episodioDaLista->is($episodio)" />
                    @endforeach
                </div>
            </section>
        @elseif ($recomendados->isNotEmpty())
            <x-fileira nome="Você também pode gostar" :titulos="$recomendados" />
        @endif
    </div>
@endsection
