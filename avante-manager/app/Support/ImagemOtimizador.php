<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ImagemOtimizador
{
    private const EXTENSOES_PERMITIDAS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Redimensiona/comprime a imagem para JPEG quando o GD com JPEG está disponível.
     * Caso contrário, devolve o conteúdo original com a extensão normalizada.
     *
     * @return array{0: string, 1: string}
     */
    public static function processar(UploadedFile $arquivo, int $maximo = 1600, int $qualidade = 82): array
    {
        $extensaoOriginal = strtolower((string) $arquivo->getClientOriginalExtension());
        if (!in_array($extensaoOriginal, self::EXTENSOES_PERMITIDAS, true)) {
            $extensaoOriginal = 'jpg';
        }
        if ($extensaoOriginal === 'jpeg') {
            $extensaoOriginal = 'jpg';
        }

        try {
            if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
                $conteudo = file_get_contents($arquivo->getRealPath());
                if ($conteudo !== false) {
                    $imagem = @imagecreatefromstring($conteudo);
                    if ($imagem !== false) {
                        $largura = imagesx($imagem);
                        $altura = imagesy($imagem);
                        $escala = min(1, $maximo / max(1, $largura), $maximo / max(1, $altura));
                        $novaLargura = max(1, (int) round($largura * $escala));
                        $novaAltura = max(1, (int) round($altura * $escala));

                        $destino = imagecreatetruecolor($novaLargura, $novaAltura);
                        $fundo = imagecolorallocate($destino, 255, 255, 255);
                        imagefilledrectangle($destino, 0, 0, $novaLargura, $novaAltura, $fundo);
                        imagecopyresampled(
                            $destino,
                            $imagem,
                            0,
                            0,
                            0,
                            0,
                            $novaLargura,
                            $novaAltura,
                            $largura,
                            $altura
                        );

                        ob_start();
                        imagejpeg($destino, null, $qualidade);
                        $saida = ob_get_clean();

                        imagedestroy($imagem);
                        imagedestroy($destino);

                        if (is_string($saida) && $saida !== '') {
                            return [$saida, 'jpg'];
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // usa o arquivo original abaixo
        }

        $original = file_get_contents($arquivo->getRealPath());

        return [is_string($original) ? $original : '', $extensaoOriginal];
    }
}
