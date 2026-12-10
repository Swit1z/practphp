<?php

use Src\Route;

Route::add('GET', '/', [Controller\Api::class, 'index']);
Route::add('POST', '/echo', [Controller\Api::class, 'echo']);
Route::add('POST', '/login', [Controller\Api::class, 'login']);

//Функции, доступные только по Bearer токену
Route::add('GET', '/user', [Controller\Api::class, 'user'])->middleware('token');
Route::add('GET', '/events', [Controller\Api::class, 'events'])->middleware('token');
