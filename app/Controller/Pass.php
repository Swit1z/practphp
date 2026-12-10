<?php

namespace Controller;

use Model\Card;
use Model\User;
use Src\Request;
use Src\View;

class Pass
{
    //Список пропусков
    public function index(Request $request): string
    {
        $cards = Card::with('user')->get();
        return (new View('card.index', ['cards' => $cards]))->render();
    }

    //Добавление пропуска
    public function create(Request $request): string
    {
        if ($request->method === 'POST') {
            $data = $request->all();
            //Проверяем заполнение обязательных полей
            if (empty($data['id_user']) || empty($data['type'])) {
                return (new View('card.form', ['message' => 'Заполните все поля', 'users' => User::all()]))->render();
            }
            Card::create($data);
            app()->route->redirect('/cards');
        }
        return (new View('card.form', ['users' => User::all()]))->render();
    }

    //Редактирование пропуска
    public function edit(Request $request): string
    {
        $card = Card::where('id_card', $request->id_card)->first();
        //Если пропуск не найден, то редирект к списку
        if (!$card) {
            app()->route->redirect('/cards');
        }
        if ($request->method === 'POST') {
            $card->id_user = $request->id_user;
            $card->type = $request->type;
            $card->status = $request->status;
            $card->save();
            app()->route->redirect('/cards');
        }
        return (new View('card.form', ['card' => $card, 'users' => User::all()]))->render();
    }

    //Удаление пропуска
    public function delete(Request $request): void
    {
        Card::where('id_card', $request->id_card)->delete();
        app()->route->redirect('/cards');
    }
}
