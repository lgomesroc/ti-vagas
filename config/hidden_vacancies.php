<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Vagas retiradas manualmente
    |--------------------------------------------------------------------------
    |
    | IDs (os mesmos da URL /vagas/{id}) de publicações que não devem aparecer
    | no portal nem nas notificações. O registro continua no banco, para que a
    | próxima coleta não recrie a vaga com um novo ID.
    |
    */

    'ids' => [
        3035, // vaga de nível especialista/sênior
    ],

];
