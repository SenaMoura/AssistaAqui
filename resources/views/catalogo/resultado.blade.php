@extends('layouts.app')

@section('titulo', $busca !== '' ? "Busca: {$busca}" : $tipo->plural())

@section('conteudo')
    <section class="pagina-resultado">
        <h1 class="title is-3">
            @if ($busca !== '')
                Resultados para <span class="destaque-texto">“{{ $busca }}”</span>
            @else
                {{ $tipo->plural() }}
            @endif
        </h1>

        @if ($titulos->isEmpty())
            <div class="aviso-vazio">
                <p class="title is-5">Nada encontrado.</p>
                <a class="button is-primary is-outlined" href="{{ route('catalogo') }}">Ver todo o catálogo</a>
            </div>
        @else
            <p class="subtitle is-6">{{ $titulos->count() }} {{ $titulos->count() === 1 ? 'título' : 'títulos' }}</p>
            <div class="grade">
                @foreach ($titulos as $titulo)
                    <x-card-titulo :titulo="$titulo" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
