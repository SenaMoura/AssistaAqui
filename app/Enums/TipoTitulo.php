<?php

namespace App\Enums;

enum TipoTitulo: string
{
    case Filme = 'filme';
    case Serie = 'serie';
    case Anime = 'anime';

    public function rotulo(): string
    {
        return match ($this) {
            self::Filme => 'Filme',
            self::Serie => 'Série',
            self::Anime => 'Anime',
        };
    }

    public function plural(): string
    {
        return match ($this) {
            self::Filme => 'Filmes',
            self::Serie => 'Séries',
            self::Anime => 'Animes',
        };
    }
}
