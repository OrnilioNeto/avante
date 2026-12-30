<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Fuso horário da presença
    |--------------------------------------------------------------------------
    |
    | Usado para definir qual é o "dia" das listas de presença e para exibir
    | os horários dos check-ins. Mantém o restante da aplicação inalterado.
    |
    */
    'timezone' => env('PRESENCAS_TIMEZONE', 'America/Sao_Paulo'),
];
