<?php

namespace Controller;

use Model\Event;
use Src\Request;
use Src\View;

class PassEvent
{
    //Журнал проходов
    public function index(Request $request): string
    {
        $search = $request->all()['search'] ?? '';
        $query = Event::with(['card.user', 'turnstile'])->orderBy('date_time', 'desc');
        //Поиск по фамилии владельца пропуска
        if ($search !== '') {
            $query->whereHas('card.user', function ($q) use ($search) {
                $q->where('surname', 'like', '%' . $search . '%');
            });
        }
        $events = $query->get();
        return (new View('event.index', ['events' => $events, 'search' => $search]))->render();
    }

    //Просмотр событий по пропуску
    public function show(Request $request): string
    {
        $events = Event::with(['card.user', 'turnstile'])->where('id_card', $request->id_card)->orderBy('date_time', 'desc')->get();
        return (new View('event.index', ['events' => $events]))->render();
    }
}
