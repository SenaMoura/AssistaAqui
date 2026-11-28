<?php

namespace App\Models;

use App\Enums\TipoTitulo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Titulo extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'tipo',
        'sinopse',
        'ano',
        'classificacao',
        'capa_url',
        'banner_url',
        'destaque',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo' => TipoTitulo::class,
            'ano' => 'integer',
            'destaque' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Episodio, $this>
     */
    public function episodios(): HasMany
    {
        return $this->hasMany(Episodio::class)
            ->orderBy('temporada')
            ->orderBy('numero');
    }
}
