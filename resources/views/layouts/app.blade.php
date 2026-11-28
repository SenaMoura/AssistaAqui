<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · AssistaAqui</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo-esfera.png') }}">
    <link rel="stylesheet" href="{{ asset('css/bulma.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-navbar />

    <main class="conteudo">
        @yield('conteudo')
    </main>

    <footer class="rodape-site">
        AssistaAqui · projeto da turma do SENAI
    </footer>
</body>
</html>
