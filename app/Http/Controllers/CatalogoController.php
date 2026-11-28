<?php

namespace App\Http\Controllers;

use App\Enums\TipoTitulo;
use App\Models\Titulo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    private const LIMITE_RECENTES = 15;

    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tipo' => ['nullable', Rule::enum(TipoTitulo::class)],
        ]);

        $busca = trim($filtros['q'] ?? '');
        $tipo = TipoTitulo::tryFrom($filtros['tipo'] ?? '');

        if ($busca === '' && $tipo === null) {
            return $this->vitrine();
        }

        return $this->resultado($busca, $tipo);
    }

    private function vitrine(): View
    {
        $destaque = Titulo::where('destaque', true)->latest()->first() ?? Titulo::latest()->first();

        return view('catalogo.vitrine', [
            'destaque' => $destaque,
            'fileiras' => $this->fileiras(),
        ]);
    }

    /**
     * @return Collection<string, \Illuminate\Database\Eloquent\Collection<int, Titulo>>
     */
    private function fileiras(): Collection
    {
        $fileiras = collect(['Adicionados recentemente' => Titulo::latest()->take(self::LIMITE_RECENTES)->get()]);

        foreach (TipoTitulo::cases() as $tipo) {
            $fileiras[$tipo->plural()] = Titulo::where('tipo', $tipo)->orderBy('nome')->get();
        }

        return $fileiras->filter(fn ($titulos) => $titulos->isNotEmpty());
    }

    private function resultado(string $busca, ?TipoTitulo $tipo): View
    {
        $titulos = Titulo::query()
            ->when($busca !== '', fn ($consulta) => $consulta->where('nome', 'like', "%{$busca}%"))
            ->when($tipo, fn ($consulta) => $consulta->where('tipo', $tipo))
            ->orderBy('nome')
            ->get();

        return view('catalogo.resultado', [
            'titulos' => $titulos,
            'busca' => $busca,
            'tipo' => $tipo,
        ]);
    }
}
