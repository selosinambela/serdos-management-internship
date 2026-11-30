<?php

// Recreate runtime directories excluded from the source-only repository.
$root = dirname(__DIR__);
$directories = [
    'bootstrap/cache',
    'storage/app/private',
    'storage/app/public',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
];

foreach ($directories as $directory) {
    $path = $root.'/'.$directory;
    if (!is_dir($path) && !mkdir($path, 0755, true) && !is_dir($path)) {
        throw new RuntimeException('Unable to create runtime directory: '.$directory);
    }
}

if (!file_exists($root.'/.env') && !copy($root.'/.env.example', $root.'/.env')) {
    throw new RuntimeException('Unable to create local environment file.');
}

if (!file_exists($root.'/database/database.sqlite') && !touch($root.'/database/database.sqlite')) {
    throw new RuntimeException('Unable to create the empty local SQLite database.');
}

echo "Local directories, environment template, and SQLite file are ready.\n";
