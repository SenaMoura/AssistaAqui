<?php

namespace App\Catalogo;

use RuntimeException;

/**
 * Converte o caminho de um arquivo no disco no endereço pelo qual o Apache o publica.
 */
class EnderecoDeMidia
{
    /**
     * @param  array<string, string>  $pastasPublicadas  pasta do disco => endereço
     */
    public function __construct(private array $pastasPublicadas) {}

    public function url(string $caminhoLocal): string
    {
        $caminho = str_replace('\\', '/', $caminhoLocal);

        foreach ($this->pastasPublicadas as $pasta => $endereco) {
            $prefixo = rtrim($pasta, '/').'/';
            if (strncasecmp($caminho, $prefixo, strlen($prefixo)) === 0) {
                $segmentos = explode('/', substr($caminho, strlen($prefixo)));

                return $endereco.'/'.implode('/', array_map('rawurlencode', $segmentos));
            }
        }

        throw new RuntimeException("{$caminhoLocal} não está em nenhuma pasta publicada (config/catalogo.php)");
    }
}
