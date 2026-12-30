<?php

namespace App\Support;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeSvg
{
    /**
     * Gera o QR Code em SVG e devolve como data URI (pronto para <img src="...">).
     */
    public static function dataUri(string $conteudo): string
    {
        return self::render($conteudo, true);
    }

    /**
     * Gera o QR Code em SVG puro.
     */
    public static function svg(string $conteudo): string
    {
        return self::render($conteudo, false);
    }

    private static function render(string $conteudo, bool $base64): string
    {
        $options = new QROptions([
            'outputBase64' => $base64,
            'addQuietzone' => true,
            'quietzoneSize' => 4,
            'eccLevel' => EccLevel::M,
            'svgAddXmlHeader' => false,
        ]);

        return (new QRCode($options))->render($conteudo);
    }
}
