<?php

namespace App\Http\Controllers;

use App\Models\Episodio;
use App\Models\Titulo;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssistirController extends Controller
{
    private const LIMITE_RECOMENDADOS = 10;

    public function show(Request $request, Titulo $titulo, ?Episodio $episodio = null): View
    {
        $episodios = $titulo->episodios;
        $episodio ??= $episodios->first() ?? abort(404);
        $temEpisodios = $episodios->count() > 1;

        $temporadas = $episodios->pluck('temporada')->unique()->values();
        $temporadaPedida = $request->integer('temporada');
        $temporadaAberta = $temporadas->contains($temporadaPedida) ? $temporadaPedida : $episodio->temporada;

        return view('assistir.show', [
            'titulo' => $titulo,
            'episodio' => $episodio,
            'temEpisodios' => $temEpisodios,
            'temporadas' => $temporadas,
            'temporadaAberta' => $temporadaAberta,
            'episodiosDaTemporada' => $episodios->where('temporada', $temporadaAberta),
            'recomendados' => $temEpisodios ? new Collection : $this->recomendados($titulo),
        ]);
    }

    /**
     * @return Collection<int, Titulo>
     */
    private function recomendados(Titulo $titulo): Collection
    {
        return Titulo::where('tipo', $titulo->tipo)
            ->whereKeyNot($titulo->getKey())
            ->inRandomOrder()
            ->take(self::LIMITE_RECOMENDADOS)
            ->get();
    }
}
