@extends('layouts.app')

@section('titulo', 'Não encontrado')

@section('conteudo')
    <section class="pagina-erro">
        <img src="{{ asset('img/logo-esfera.png') }}" alt="" width="120" height="120">
        <h1 class="title is-3">Esse título não está aqui</h1>
        <p>O filme, série ou episódio que você procurou não existe ou foi removido.</p>
        <a class="button is-primary" href="{{ route('catalogo') }}">Voltar para o início</a>
    </section>
@endsection
