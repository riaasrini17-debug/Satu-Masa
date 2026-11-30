<?php

// Penyimpanan sementara khusus Vercel
if (getenv('VERCEL')) {
    $storage = '/tmp/satumasa/storage';

    $directories = [
        $storage . '/framework/cache/data',
        $storage . '/framework/sessions',
        $storage . '/framework/views',
        $storage . '/logs',
    ];

    foreach ($directories as $directory) {
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
    }

    putenv('LARAVEL_STORAGE_PATH=' . $storage);
    $_ENV['LARAVEL_STORAGE_PATH'] = $storage;
    $_SERVER['LARAVEL_STORAGE_PATH'] = $storage;
}

require __DIR__ . '/../public/index.php';