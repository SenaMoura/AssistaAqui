<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Episodio extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'temporada',
        'numero',
        'nome',
        'duracao_min',
        'miniatura_url',
        'video_url',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'temporada' => 'integer',
            'numero' => 'integer',
            'duracao_min' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Titulo, $this>
     */
    public function titulo(): BelongsTo
    {
        return $this->belongsTo(Titulo::class);
    }
}
