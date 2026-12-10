<?php

namespace Controller;

use Model\Card;
use Model\User;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class Pass
{
    //Список пропусков
    public function index(Request $request): string
    {
        $search = $request->all()['search'] ?? '';
        $query = Card::with('user');
        //Поиск по фамилии владельца пропуска
        if ($search !== '') {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('surname', 'like', '%' . $search . '%');
            });
        }
        $cards = $query->get();
        return (new View('card.index', ['cards' => $cards, 'search' => $search]))->render();
    }

    //Добавление пропуска
    public function create(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'id_user' => ['required'],
                'type' => ['required'],
                'photo' => ['file', 'image:2'],
            ], [
                'required' => 'Поле :field пусто',
                'file' => 'Файл :field не загружен',
                'image' => 'Поле :field должно быть изображением не больше 2 МБ',
            ]);

            if ($validator->fails()) {
                return (new View('card.form', ['message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE), 'users' => User::all()]))->render();
            }

            Card::create($this->cardData($request->all()));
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
            $validator = new Validator($request->all(), [
                'id_user' => ['required'],
                'type' => ['required'],
                'photo' => ['file', 'image:2'],
            ], [
                'required' => 'Поле :field пусто',
                'file' => 'Файл :field не загружен',
                'image' => 'Поле :field должно быть изображением не больше 2 МБ',
            ]);

            if ($validator->fails()) {
                return (new View('card.form', ['message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE), 'card' => $card, 'users' => User::all()]))->render();
            }

            $data = $this->cardData($request->all());
            $card->id_user = $data['id_user'];
            $card->type = $data['type'];
            $card->status = $data['status'];
            //Новое фото заменяет старое, если оно было загружено
            if ($data['photo']) {
                $card->photo = $data['photo'];
            }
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

    //Данные пропуска с сохранением загруженного фото
    private function cardData(array $data): array
    {
        $photo = $data['photo'] ?? null;
        unset($data['photo']);
        $data['photo'] = null;
        if (!empty($photo['tmp_name'])) {
            $data['photo'] = $this->uploadPhoto($photo);
        }
        return $data;
    }

    //Сохранение фото пропуска
    private function uploadPhoto(array $file): string
    {
        $dir = __DIR__ . '/../../public/uploads';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $name = uniqid() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        move_uploaded_file($file['tmp_name'], $dir . '/' . $name);
        return $name;
    }
}
