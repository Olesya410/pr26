<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // РЕГИСТРАЦИЯ (Добавляем возможность стать админом)
    public function register(Request $request)
    {
        // Проверяем, есть ли у текущего пользователя право регистрировать админов
        if (auth()->check() && auth()->user()->role === 'admin') {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:6|confirmed',
                'role' => 'required|in:user,admin', // Добавляем валидацию роли
            ]);
        } else {
            // Обычный пользователь может зарегистрировать только обычного пользователя
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:6|confirmed',
            ]);
            $validated['role'] = 'user'; // Принудительно ставим роль user
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'user', // Если роль не передана, ставим user
        ]);

        return redirect()->route('login')->with('success', 'Регистрация прошла успешно!');
    }

    // ФОРМА ВХОДА ДЛЯ ПОЛЬЗОВАТЕЛЕЙ
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ОБРАБОТКА ВХОДА ДЛЯ ПОЛЬЗОВАТЕЛЕЙ
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Перенаправляем в зависимости от роли
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('cabinet');
        }

        return back()->withErrors([
            'email' => 'Неверный email или пароль.',
        ])->onlyInput('email');
    }
    
    // ФОРМА ВХОДА ДЛЯ АДМИНА (Отдельная страница)
    public function showAdminLoginForm()
    {
        return view('auth.admin-login');
    }
    
    // ОБРАБОТКА ВХОДА ДЛЯ АДМИНА (Отдельный метод)
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Проверяем, что залогинившийся — админ
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                // Если это обычный пользователь, выкидываем его и показываем ошибку
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Эта учетная запись не имеет прав администратора.',
                ]);
            }
        }
        
        return back()->withErrors([
            'email' => 'Неверный email или пароль.',
        ]);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function cabinet()
    {
        $user = auth()->user();
        return view('cabinet', compact('user'));
    }
}