<?php

namespace Controller;

use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class Site
{
    public function index(Request $request): string
    {
        return (new View('site.hello', ['message' => 'Добро пожаловать!']))->render();
    }

    public function hello(): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        // Передаем данные текущего пользователя в шаблон
        return (new View())->render('site.hello', [
            'message' => 'Добро пожаловать!',
            'user' => Auth::user()
        ]);
    }

    public function signup(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'surname' => ['required'],
                'name' => ['required'],
                'login' => ['required', 'login', 'unique:users,login'],
                'password' => ['required']
            ], [
                'required' => 'Поле :field пусто',
                'login' => 'Поле :field должно содержать только латинские буквы и цифры',
                'unique' => 'Поле :field должно быть уникально'
            ]);

            if ($validator->fails()) {
                return (new View('site.signup', ['message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)]))->render();
            }

            $data = $request->all();
            //Роль по умолчанию для зарегистрированных пользователей
            $data['role'] = 'пользователь';

            if (User::create($data)) {
                app()->route->redirect('/login');
                return false;
            }
        }
        return (new View('site.signup'))->render();
    }
//    public function login(Request $request): string
//    {
//        if ($request->method === 'GET') return (new View())->render('site.login', ['message' => ['login' => $request->get('login'), 'password' => $request->get('password')]]);
//        var_dump($request);
//        if (Auth::attempt([
//            'login' => $request->get('login'),
//            'password' => $request->get('password')
//        ])) {
//            app()->route->redirect('/');
//        }
//        return (new View())->render('site.login', ['message' => 'Неправильные данные']);
//
//    }

    public function login(Request $request): string
    {
        //Если просто обращение к странице, то отобразить форму
        if ($request->method === 'GET') {
            return (new View('site.login'))->render();
        }
        $data = $request->all();
        //Проверяем заполнение обязательных полей
        if (empty($data['login']) || empty($data['password'])) {
            return (new View('site.login', ['message' => 'Заполните все поля']))->render();
        }
        //Если удалось аутентифицировать пользователя, то редирект
        if (Auth::attempt($data)) {
            app()->route->redirect('/hello');
            return false;
        }
        //Если аутентификация не удалась, то сообщение об ошибке
        return (new View('site.login', ['message' => 'Неправильные логин или пароль']))->render();
    }

    public function logout(): void
    {
        Auth::logout();
        app()->route->redirect('/hello');
    }

}