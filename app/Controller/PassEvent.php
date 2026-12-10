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
        $events = Event::with(['card.user', 'turnstile'])->orderBy('date_time', 'desc')->get();
        return (new View('event.index', ['events' => $events]))->render();
    }

    //Просмотр событий по пропуску
    public function show(Request $request): string
    {
        $events = Event::with(['card.user', 'turnstile'])->where('id_card', $request->id_card)->orderBy('date_time', 'desc')->get();
        return (new View('event.index', ['events' => $events]))->render();
    }
}
