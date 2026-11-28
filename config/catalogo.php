<?php

return [

    'ffmpeg' => env('CATALOGO_FFMPEG', 'ffmpeg'),

    'pasta_catalogo' => database_path('catalogo'),

    'pasta_imagens' => env('CATALOGO_PASTA_IMAGENS', 'C:/AssistaAqui-videos/imagens'),

    /*
     * Pasta do disco => endereço pelo qual o Apache a publica. Tem que bater com os Alias de
     * C:\xampp\apache\conf\extra\httpd-assistaaqui.conf: o vídeo é servido pelo Apache, não pelo
     * Laravel, porque o Apache aceita Range (dá para avançar o vídeo) e vários espectadores.
     */
    'pastas_publicadas' => [
        'C:/AssistaAqui-videos' => '/midia/videos',
        'F:/Movies' => '/midia/filmes-originais',
    ],

];
