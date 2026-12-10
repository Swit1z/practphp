<?php

namespace Controller;

use Model\User;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class UserController
{
    //Добавление пользователя администратором
    public function create(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'surname' => ['required'],
                'name' => ['required'],
                'login' => ['required', 'login', 'unique:users,login'],
                'password' => ['required'],
                'role' => ['required']
            ], [
                'required' => 'Поле :field пусто',
                'login' => 'Поле :field должно содержать только латинские буквы и цифры',
                'unique' => 'Поле :field должно быть уникально'
            ]);

            if ($validator->fails()) {
                return (new View('user.create', ['message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)]))->render();
            }

            User::create($request->all());
            return (new View('user.create', ['message' => 'Пользователь добавлен']))->render();
        }
        return (new View('user.create'))->render();
    }
}
