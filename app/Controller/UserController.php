<?php

namespace Controller;

use Model\User;
use Src\Request;
use Src\View;

class UserController
{
    //Добавление пользователя администратором
    public function create(Request $request): string
    {
        if ($request->method === 'POST') {
            $data = $request->all();
            //Проверяем заполнение обязательных полей
            if (empty($data['surname']) || empty($data['name']) || empty($data['login']) || empty($data['password']) || empty($data['role'])) {
                return (new View('user.create', ['message' => 'Заполните все поля']))->render();
            }
            //Проверяем, что логин не занят
            if (User::where('login', $data['login'])->first()) {
                return (new View('user.create', ['message' => 'Пользователь с таким логином уже существует']))->render();
            }
            User::create($data);
            return (new View('user.create', ['message' => 'Пользователь добавлен']))->render();
        }
        return (new View('user.create'))->render();
    }
}
