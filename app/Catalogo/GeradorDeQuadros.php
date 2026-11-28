<?php

namespace App\Catalogo;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use RuntimeException;

/**
 * Tira um quadro do vídeo com o ffmpeg para servir de capa, banner ou miniatura.
 * Muitos filmes têm cenas escuras: tenta vários pontos e fica com o primeiro bem iluminado.
 */
class GeradorDeQuadros
{
    private const QUALIDADE_JPEG = 4;

    // brilho médio (luma 0-255) a partir do qual o quadro já serve de capa
    private const BRILHO_SUFICIENTE = 55;

    // deslocamentos (fração da duração) somados à posição pedida, na ordem em que são tentados
    private const DESLOCAMENTOS = [0.0, 0.08, -0.08, 0.16, -0.12, 0.24];

    public function __construct(private string $ffmpeg) {}

    public function gerar(string $video, int $duracaoSeg, float $posicao, int $largura, string $destino): void
    {
        if (File::exists($destino)) {
            return;
        }
        File::ensureDirectoryExists(dirname($destino));

        $melhorBrilho = -1.0;
        $candidato = $destino.'.candidato.jpg';
        foreach (self::DESLOCAMENTOS as $deslocamento) {
            $segundo = $duracaoSeg * min(0.9, max(0.05, $posicao + $deslocamento));
            $this->extrair($video, $segundo, $largura, $candidato);
            $brilho = $this->brilhoMedio($candidato);
            if ($brilho > $melhorBrilho) {
                $melhorBrilho = $brilho;
                File::move($candidato, $destino);
            }
            if ($melhorBrilho >= self::BRILHO_SUFICIENTE) {
                break;
            }
        }
        File::delete($candidato);
    }

    private function extrair(string $video, float $segundo, int $largura, string $destino): void
    {
        $resultado = Process::run([
            $this->ffmpeg, '-v', 'error', '-ss', (string) round($segundo, 1), '-i', $video,
            '-frames:v', '1', '-vf', "scale={$largura}:-2", '-q:v', (string) self::QUALIDADE_JPEG, '-y', $destino,
        ]);

        if ($resultado->failed() || ! File::exists($destino)) {
            throw new RuntimeException("ffmpeg não gerou o quadro de {$video}: {$resultado->errorOutput()}");
        }
    }

    private function brilhoMedio(string $imagem): float
    {
        $resultado = Process::run([
            $this->ffmpeg, '-v', 'error', '-i', $imagem,
            '-vf', 'signalstats,metadata=print:key=lavfi.signalstats.YAVG:file=-', '-f', 'null', '-',
        ]);

        if (preg_match('/YAVG=([\d.]+)/', $resultado->output(), $partes) !== 1) {
            throw new RuntimeException("Não consegui medir o brilho de {$imagem}: {$resultado->errorOutput()}");
        }

        return (float) $partes[1];
    }
}
