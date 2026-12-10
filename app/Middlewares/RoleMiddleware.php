<?php


namespace Middlewares;

use Src\Auth\Auth;
use Src\Request;

class RoleMiddleware
{
    public function handle(Request $request, $role = null)
    {
        //Если роль пользователя не совпадает с требуемой, то редирект на главную
        if (!Auth::check() || Auth::user()->role !== $role) {
            app()->route->redirect('/hello');
        }
    }
}
