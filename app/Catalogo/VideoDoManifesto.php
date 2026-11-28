<?php

namespace App\Catalogo;

/**
 * Uma linha do _manifesto.csv gerado por ferramentas\converter-videos.ps1.
 */
final readonly class VideoDoManifesto
{
    public function __construct(
        public string $origem,
        public string $video,
        public int $duracaoSeg,
    ) {}

    public function nomeDoArquivoOriginal(): string
    {
        return basename(str_replace('\\', '/', $this->origem));
    }

    public function duracaoMin(): int
    {
        return max(1, intdiv($this->duracaoSeg + 30, 60));
    }
}
