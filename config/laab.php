<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cuenta única de administrador (RF1 / política del laboratorio)
    |--------------------------------------------------------------------------
    |
    | Solo este correo puede tener el rol "Administrador". El registro público
    | y el alta manual desde el panel crean únicamente usuarios "Cliente".
    |
    */

    'admin_email' => env('LAAB_ADMIN_EMAIL', 'admin@laab.com'),

];
