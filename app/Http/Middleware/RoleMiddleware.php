<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
     /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Если пользователь не залогинен, отправляем его на логин
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Проверяем, есть ли роль текущего пользователя в списке разрешенных ролей ($roles)
        if (in_array(Auth::user()->role, $roles)) {
            return $next($request);
        }
        
        // Если роли нет — возвращаем ошибку 403 (Доступ запрещен)
        abort(403, 'У вас нет прав доступа к этой странице.');
    }
}