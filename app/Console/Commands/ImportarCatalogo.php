<?php

namespace App\Console\Commands;

use App\Catalogo\EnderecoDeMidia;
use App\Catalogo\GeradorDeQuadros;
use App\Catalogo\LeitorDeManifesto;
use App\Catalogo\VideoDoManifesto;
use App\Enums\TipoTitulo;
use App\Models\Titulo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Cadastra os filmes e séries de database/catalogo/*.json. Os vídeos vêm dos manifestos que
 * ferramentas\converter-videos.ps1 grava; capa, banner e miniaturas são quadros do próprio vídeo.
 * Pode rodar de novo: atualiza o que já existe e não refaz imagens prontas.
 */
class ImportarCatalogo extends Command
{
    // --apenas=filmes enquanto as séries ainda estão sendo convertidas
    protected $signature = 'catalogo:importar {--apenas= : filmes ou series}';

    protected $description = 'Cadastra filmes e séries de database/catalogo a partir dos vídeos convertidos';

    // fração da duração onde o quadro é tirado: longe da abertura e dos créditos
    private const POSICAO_CAPA = 0.30;

    private const POSICAO_BANNER = 0.45;

    private const POSICAO_MINIATURA = 0.35;

    private const LARGURA_CAPA = 640;

    private const LARGURA_BANNER = 1600;

    private const LARGURA_MINIATURA = 400;

    private EnderecoDeMidia $endereco;

    private GeradorDeQuadros $quadros;

    private LeitorDeManifesto $leitor;

    public function handle(LeitorDeManifesto $leitor): int
    {
        $this->leitor = $leitor;
        $this->endereco = new EnderecoDeMidia(config('catalogo.pastas_publicadas'));
        $this->quadros = new GeradorDeQuadros(config('catalogo.ffmpeg'));

        $apenas = $this->option('apenas');
        if ($apenas !== 'series') {
            $this->importarFilmes($this->lerCatalogo('filmes.json'));
        }
        if ($apenas !== 'filmes') {
            foreach ($this->lerCatalogo('series.json')['series'] as $serie) {
                $this->importarSerie($serie);
            }
        }

        $this->info(sprintf('Catálogo: %d títulos.', Titulo::count()));

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $catalogo
     */
    private function importarFilmes(array $catalogo): void
    {
        $videos = $this->videosPorArquivo($catalogo['manifesto'], $catalogo['raiz_origem']);

        foreach ($catalogo['filmes'] as $filme) {
            $video = $videos[$this->chaveDoArquivo($filme['arquivo'])]
                ?? throw new RuntimeException("Filme sem vídeo convertido no manifesto: {$filme['arquivo']}");
            $titulo = $this->salvarTitulo($filme, TipoTitulo::Filme, $video);
            $this->salvarEpisodio($titulo, 1, 1, $filme['nome'], $video);
            $this->line("filme: {$filme['nome']}");
        }
    }

    /**
     * @param  array<string, mixed>  $serie
     */
    private function importarSerie(array $serie): void
    {
        $episodios = [];
        foreach ($serie['temporadas'] as $temporada) {
            foreach ($this->leitor->ler($temporada['manifesto']) as $video) {
                $episodios[] = [$temporada['numero'], ...$this->numeroENome($video, $temporada['padrao_episodio']), $video];
            }
        }
        if ($episodios === []) {
            throw new RuntimeException("Série sem episódios convertidos: {$serie['nome']}");
        }

        $titulo = $this->salvarTitulo($serie, TipoTitulo::from($serie['tipo']), $episodios[0][3]);
        foreach ($episodios as [$temporada, $numero, $nome, $video]) {
            $this->salvarEpisodio($titulo, $temporada, $numero, $nome, $video);
        }
        $this->line(sprintf('%s: %s, %d episódios', $titulo->tipo->rotulo(), $titulo->nome, count($episodios)));
    }

    /**
     * @param  array<string, mixed>  $dados
     */
    private function salvarTitulo(array $dados, TipoTitulo $tipo, VideoDoManifesto $video): Titulo
    {
        $slug = Str::slug($dados['nome']);
        $destaque = $dados['destaque'] ?? false;

        return Titulo::updateOrCreate(['nome' => $dados['nome']], [
            'tipo' => $tipo,
            'sinopse' => $dados['sinopse'],
            'ano' => $dados['ano'],
            'classificacao' => $dados['classificacao'],
            'capa_url' => $this->quadro($video, self::POSICAO_CAPA, self::LARGURA_CAPA, "titulos/{$slug}-capa.jpg"),
            'banner_url' => $destaque
                ? $this->quadro($video, self::POSICAO_BANNER, self::LARGURA_BANNER, "titulos/{$slug}-banner.jpg")
                : null,
            'destaque' => $destaque,
        ]);
    }

    private function salvarEpisodio(Titulo $titulo, int $temporada, int $numero, string $nome, VideoDoManifesto $video): void
    {
        $miniatura = sprintf('episodios/%s/t%d-e%d.jpg', Str::slug($titulo->nome), $temporada, $numero);

        $titulo->episodios()->updateOrCreate(['temporada' => $temporada, 'numero' => $numero], [
            'nome' => $nome,
            'duracao_min' => $video->duracaoMin(),
            'miniatura_url' => $this->quadro($video, self::POSICAO_MINIATURA, self::LARGURA_MINIATURA, $miniatura),
            'video_url' => $this->endereco->url($video->video),
        ]);
    }

    private function quadro(VideoDoManifesto $video, float $posicao, int $largura, string $arquivoRelativo): string
    {
        $destino = config('catalogo.pasta_imagens').'/'.$arquivoRelativo;
        $this->quadros->gerar($video->video, $video->duracaoSeg, $posicao, $largura, $destino);

        return $this->endereco->url($destino);
    }

    /**
     * @return array{0: int, 1: string}
     */
    private function numeroENome(VideoDoManifesto $video, string $padrao): array
    {
        $arquivo = $video->nomeDoArquivoOriginal();
        if (preg_match($padrao, $arquivo, $partes) !== 1) {
            throw new RuntimeException("Nome de episódio fora do padrão {$padrao}: {$arquivo}");
        }
        $numero = (int) $partes['numero'];
        $nome = trim($partes['nome'] ?? '');

        // arquivos sem nome do episódio (Asgard) ou com o marcador genérico "Episódio"
        return [$numero, in_array($nome, ['', 'Episódio'], true) ? "Episódio {$numero}" : $nome];
    }

    /**
     * @return array<string, VideoDoManifesto> chave = caminho relativo à raiz dos originais
     */
    private function videosPorArquivo(string $manifesto, string $raizOrigem): array
    {
        $raiz = $this->chaveDoArquivo($raizOrigem).'/';
        $videos = [];
        foreach ($this->leitor->ler($manifesto) as $video) {
            $videos[Str::after($this->chaveDoArquivo($video->origem), $raiz)] = $video;
        }

        return $videos;
    }

    private function chaveDoArquivo(string $caminho): string
    {
        return mb_strtolower(str_replace('\\', '/', $caminho));
    }

    /**
     * @return array<string, mixed>
     */
    private function lerCatalogo(string $arquivo): array
    {
        $caminho = config('catalogo.pasta_catalogo').'/'.$arquivo;

        return json_decode(File::get($caminho), true, flags: JSON_THROW_ON_ERROR);
    }
}
