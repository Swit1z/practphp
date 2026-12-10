<?php
declare(strict_types=1);
// СТРОГО ПЕРВАЯ СТРОЧКА

//Для встроенного сервера php отдаем статические файлы как есть
if (php_sapi_name() === 'cli-server' && is_file($_SERVER['DOCUMENT_ROOT'] . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

//Сессия должна быть запущена до вывода страницы
session_start();

try {
    $app = require_once __DIR__ . '/../core/bootstrap.php';
    $app->run();
} catch (\Throwable $exception) {
    echo '<pre>';
    print_r($exception);
    echo '</pre>';
}