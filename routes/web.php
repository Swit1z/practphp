<?php

use Src\Route;


Route::add('GET', '/', [Controller\Site::class, 'index']);
Route::add('GET', '/post', [Controller\Site::class, 'index']);

Route::add(['GET', 'POST'], '/hello', [Controller\Site::class, 'hello'])->middleware('auth');

Route::add('GET', '/logout', [Controller\Site::class, 'logout']);


Route::add('GET', '/signup', [Controller\Site::class, 'signup']);
Route::add('POST', '/signup', [Controller\Site::class, 'signup']);

Route::add('GET', '/login', [Controller\Site::class, 'login']);
Route::add('POST', '/login', [Controller\Site::class, 'login']);

//Пропуска
Route::add('GET', '/cards', [Controller\Pass::class, 'index'])->middleware('auth', 'role:администратор,служба безопасности');
Route::add(['GET', 'POST'], '/cards/create', [Controller\Pass::class, 'create'])->middleware('auth', 'role:администратор');
Route::add(['GET', 'POST'], '/cards/edit', [Controller\Pass::class, 'edit'])->middleware('auth', 'role:администратор');
Route::add('POST', '/cards/delete', [Controller\Pass::class, 'delete'])->middleware('auth', 'role:администратор');

//Проходы
Route::add('GET', '/events', [Controller\PassEvent::class, 'index'])->middleware('auth', 'role:администратор,служба безопасности');
Route::add('GET', '/events/card', [Controller\PassEvent::class, 'show'])->middleware('auth', 'role:администратор,служба безопасности');

//Пользователи
Route::add(['GET', 'POST'], '/users/create', [Controller\UserController::class, 'create'])->middleware('auth', 'role:администратор');
