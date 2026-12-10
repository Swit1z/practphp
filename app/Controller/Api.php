<?php

namespace Controller;

use Model\Card;
use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\View;

class Api
{
    //Список пропусков в формате json
    public function index(): void
    {
        $cards = Card::with('user')->get()->toArray();

        (new View())->toJSON($cards);
    }

    //Возврат отправленных данных
    public function echo(Request $request): void
    {
        (new View())->toJSON($request->all());
    }

    //Аутентификация и выдача токена
    public function login(Request $request): void
    {
        $data = json_decode(file_get_contents("php://input"), true) ?? $request->all();
        if ($data) {
            $request->set('login', $data['login'] ?? '');
            $request->set('password', $data['password'] ?? '');
        }

        //Проверяем логин и пароль
        if (!Auth::attempt(['login' => $request->login, 'password' => $request->password])) {
            (new View())->toJSON(['error' => 'Неправильные логин или пароль'], 401);
        }

        //Генерируем токен и сохраняем его пользователю
        $user = Auth::user();
        $user->token = md5($user->login . time());
        $user->save();

        (new View())->toJSON(['token' => $user->token]);
    }

    //Проходы по пропуску, доступно только по Bearer токену
    public function events(Request $request): void
    {
        $card = Card::with(['events.turnstile'])->where('id_card', $request->id_card)->first();
        if (!$card) {
            (new View())->toJSON(['error' => 'Пропуск не найден'], 404);
        }

        (new View())->toJSON($card->toArray());
    }

    //Текущий пользователь
    public function user(): void
    {
        (new View())->toJSON(Auth::user()->toArray());
    }
}
