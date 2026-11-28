<?php

namespace App\Catalogo;

use RuntimeException;

class LeitorDeManifesto
{
    private const BOM = "\u{FEFF}";

    /**
     * @return list<VideoDoManifesto>
     */
    public function ler(string $caminho): array
    {
        $arquivo = @fopen($caminho, 'r');
        if ($arquivo === false) {
            throw new RuntimeException("Manifesto não encontrado: {$caminho} (a conversão já rodou?)");
        }

        // o Export-Csv do PowerShell grava BOM; ele precisa sair antes do fgetcsv ver as aspas
        if (fread($arquivo, strlen(self::BOM)) !== self::BOM) {
            rewind($arquivo);
        }
        $cabecalho = fgetcsv($arquivo, escape: '');
        $videos = [];
        while (($linha = fgetcsv($arquivo, escape: '')) !== false) {
            $campos = array_combine($cabecalho, $linha);
            $videos[] = new VideoDoManifesto($campos['origem'], $campos['video'], (int) $campos['duracao_seg']);
        }
        fclose($arquivo);

        return $videos;
    }
}
