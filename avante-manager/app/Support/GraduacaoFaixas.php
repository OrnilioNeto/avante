<?php

namespace App\Support;

class GraduacaoFaixas
{
    public static function todas(): array
    {
        return config('graduacoes.faixas', []);
    }

    public static function grupos(): array
    {
        return config('graduacoes.grupos', []);
    }

    public static function valores(): array
    {
        return array_keys(self::todas());
    }

    public static function normalizar(?string $valor): ?string
    {
        if ($valor === null) {
            return null;
        }

        $v = mb_strtolower(trim($valor));
        $v = strtr($v, [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
            'é' => 'e', 'ê' => 'e', 'í' => 'i',
            'ó' => 'o', 'ô' => 'o', 'ú' => 'u', 'ç' => 'c',
        ]);
        $v = preg_replace('/\s+/', ' ', $v) ?? $v;
        $v = str_replace(' com ', ' e ', $v);
        if (str_starts_with($v, 'faixa ')) {
            $v = trim(substr($v, 6));
        }
        $v = str_replace(
            ['branco', 'amarelo', 'roxo', 'preto', 'vermelho'],
            ['branca', 'amarela', 'roxa', 'preta', 'vermelha'],
            $v
        );

        return array_key_exists($v, self::todas()) ? $v : null;
    }

    public static function nome(?string $valor): string
    {
        $chave = self::normalizar($valor);
        if ($chave !== null) {
            return self::todas()[$chave]['nome'];
        }

        return $valor ? ucfirst(trim($valor)) : 'Branca';
    }

    public static function dados(?string $valor): array
    {
        $chave = self::normalizar($valor) ?? 'branca';
        $faixas = self::todas();
        $base = $faixas[$chave] ?? [
            'nome' => self::nome($valor),
            'cor' => '#4b6b55',
            'listra_central' => null,
            'ponta' => '#141414',
        ];

        $hex = ltrim($base['cor'], '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;
        $textoClaro = $luminance > 0.56;

        return array_merge($base, [
            'chave' => $chave,
            'texto' => $textoClaro ? '#172018' : '#ffffff',
            'texto_sombra' => $textoClaro ? '0 1px 0 rgba(255,255,255,.25)' : '0 2px 4px rgba(0,0,0,.28)',
            'tem_listra_central' => !empty($base['listra_central']),
        ]);
    }
}
