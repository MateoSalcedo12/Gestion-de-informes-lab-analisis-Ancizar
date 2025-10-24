<?php

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

// Asegurar que la app esté lista
$app->make('config');

// Contar registros
$count = \App\Models\Muestra::count();
echo $count . PHP_EOL;


