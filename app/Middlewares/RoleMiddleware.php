<?php


namespace Middlewares;

use Src\Auth\Auth;
use Src\Request;

class RoleMiddleware
{
    public function handle(Request $request, $role = null)
    {
        //Проверяем, что роль пользователя входит в список разрешенных
        $roles = explode(',', $role);
        if (!Auth::check() || !in_array(Auth::user()->role, $roles)) {
            app()->route->redirect('/hello');
        }
    }
}
