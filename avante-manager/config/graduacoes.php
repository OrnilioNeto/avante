<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sequência oficial de faixas (IBJJF)
    |--------------------------------------------------------------------------
    | Valores em minúsculo usados no banco (alunos.faixa, users.faixa e
    | graduacao_parametros.faixa). A ordem de "grupos" é a ordem exibida
    | no seletor de graduação.
    */
    'grupos' => [
        'Todas as idades' => [
            'branca',
        ],
        'Infantil (4 a 15 anos)' => [
            'cinza e branca',
            'cinza',
            'cinza e preta',
            'amarela e branca',
            'amarela',
            'amarela e preta',
            'laranja e branca',
            'laranja',
            'laranja e preta',
            'verde e branca',
            'verde',
            'verde e preta',
        ],
        'Adulto (a partir de 16 anos)' => [
            'azul',
            'roxa',
            'marrom',
            'preta',
            'vermelha e preta',
            'vermelha e branca',
            'vermelha',
        ],
    ],

    'faixas' => [
        // Todas as idades
        'branca' => [
            'nome' => 'Branca',
            'cor' => '#f3f3ee',
            'listra_central' => null,
            'ponta' => '#141414',
        ],

        // Infantil (4 a 15 anos)
        'cinza e branca' => [
            'nome' => 'Cinza e branca',
            'cor' => '#9aa2a8',
            'listra_central' => '#ffffff',
            'ponta' => '#141414',
        ],
        'cinza' => [
            'nome' => 'Cinza',
            'cor' => '#9aa2a8',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
        'cinza e preta' => [
            'nome' => 'Cinza e preta',
            'cor' => '#9aa2a8',
            'listra_central' => '#141414',
            'ponta' => '#141414',
        ],
        'amarela e branca' => [
            'nome' => 'Amarela e branca',
            'cor' => '#f1c232',
            'listra_central' => '#ffffff',
            'ponta' => '#141414',
        ],
        'amarela' => [
            'nome' => 'Amarela',
            'cor' => '#f1c232',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
        'amarela e preta' => [
            'nome' => 'Amarela e preta',
            'cor' => '#f1c232',
            'listra_central' => '#141414',
            'ponta' => '#141414',
        ],
        'laranja e branca' => [
            'nome' => 'Laranja e branca',
            'cor' => '#e87b23',
            'listra_central' => '#ffffff',
            'ponta' => '#141414',
        ],
        'laranja' => [
            'nome' => 'Laranja',
            'cor' => '#e87b23',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
        'laranja e preta' => [
            'nome' => 'Laranja e preta',
            'cor' => '#e87b23',
            'listra_central' => '#141414',
            'ponta' => '#141414',
        ],
        'verde e branca' => [
            'nome' => 'Verde e branca',
            'cor' => '#2f7d32',
            'listra_central' => '#ffffff',
            'ponta' => '#141414',
        ],
        'verde' => [
            'nome' => 'Verde',
            'cor' => '#2f7d32',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
        'verde e preta' => [
            'nome' => 'Verde e preta',
            'cor' => '#2f7d32',
            'listra_central' => '#141414',
            'ponta' => '#141414',
        ],

        // Adulto (a partir de 16 anos)
        'azul' => [
            'nome' => 'Azul',
            'cor' => '#1f4e9c',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
        'roxa' => [
            'nome' => 'Roxa',
            'cor' => '#5b2a86',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
        'marrom' => [
            'nome' => 'Marrom',
            'cor' => '#6b4226',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
        'preta' => [
            'nome' => 'Preta',
            'cor' => '#1b1b1b',
            'listra_central' => null,
            'ponta' => '#0b0b0b',
        ],
        'vermelha e preta' => [
            'nome' => 'Vermelha e preta',
            'cor' => '#b81d2c',
            'listra_central' => '#141414',
            'ponta' => '#141414',
        ],
        'vermelha e branca' => [
            'nome' => 'Vermelha e branca',
            'cor' => '#b81d2c',
            'listra_central' => '#ffffff',
            'ponta' => '#141414',
        ],
        'vermelha' => [
            'nome' => 'Vermelha',
            'cor' => '#b81d2c',
            'listra_central' => null,
            'ponta' => '#141414',
        ],
    ],
];
