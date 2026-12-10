<?php

function app()
{
    global $app;
    return $app;
}

//Путь до файлов из директории public
function asset(string $path): string
{
    //Если корнем сайта является директория public, префикс не нужен
    $prefix = is_dir($_SERVER['DOCUMENT_ROOT'] . '/public') ? '/public' : '';
    return app()->settings->getRootPath() . $prefix . '/' . ltrim($path, '/');
}
