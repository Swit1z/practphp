<?php

namespace Middlewares;

use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\View;

class TokenMiddleware
{
    public function handle(Request $request)
    {
        //Получаем токен из заголовка Authorization
        $header = $request->headers['Authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = trim(str_replace('Bearer', '', $header));

        //Ищем пользователя по токену
        $user = $token ? User::where('token', $token)->first() : null;
        if (!$user) {
            (new View())->toJSON(['error' => 'Unauthorized'], 401);
        }

        //Авторизуем пользователя, чтобы методы Auth работали как обычно
        Auth::login($user);
        return $request;
    }
}
