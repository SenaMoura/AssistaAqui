@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    @if ($destaque)
        <x-banner-destaque :titulo="$destaque" />
    @endif

    <div @class(['fileiras', 'sem-destaque' => ! $destaque])>
        @forelse ($fileiras as $nome => $titulos)
            <x-fileira :nome="$nome" :titulos="$titulos" />
        @empty
            <div class="aviso-vazio">
                <p class="title is-4">Nenhum título cadastrado ainda</p>
                <p>Assim que os filmes, séries e animes forem adicionados, eles aparecem aqui.</p>
            </div>
        @endforelse
    </div>
@endsection
