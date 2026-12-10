<?php

namespace Controller;

use Model\Post;
use Src\View;
use Src\Request;
use Model\User;
use Src\Auth\Auth;

class Site
{
    public function index(Request $request): string
    {
        $posts = Post::all();
        return (new View())->render('site.post', ['posts' => $posts]);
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
            $data = $request->all();
            //Проверяем заполнение обязательных полей
            if (empty($data['surname']) || empty($data['name']) || empty($data['login']) || empty($data['password'])) {
                return (new View('site.signup', ['message' => 'Заполните все поля']))->render();
            }
            //Проверяем, что логин не занят
            if (User::where('login', $data['login'])->first()) {
                return (new View('site.signup', ['message' => 'Пользователь с таким логином уже существует']))->render();
            }
            //Роль по умолчанию для зарегистрированных пользователей
            $data['role'] = 'пользователь';

            if (User::create($data)) {
                return (new View('site.signup', ['message' => 'Вы успешно зарегистрированы']))->render();
            }
            return (new View('site.signup', ['message' => 'Не удалось зарегистрировать пользователя']))->render();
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