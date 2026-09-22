<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Проверяем, авторизован ли пользователь
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Получаем пользователя
        $user = Auth::user();

        // Проверяем, имеет ли пользователь роль администратора
        // Вариант 1: Проверка по конкретной роли
        if (!$user->hasRole('admin')) {
            // Можно также проверять is_admin, если у вас есть такое поле
            // if (!$user->is_admin) {
            
            // Для API возвращаем JSON ошибку
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Доступ запрещен. Требуются права администратора.'
                ], 403);
            }
            
            // Для веб-запросов перенаправляем с сообщением
            return redirect('/')->with('error', 'Доступ запрещен. Требуются права администратора.');
        }

        return $next($request);
    }
}
}
