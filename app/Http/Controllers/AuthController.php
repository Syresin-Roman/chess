<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        // не более 5 неудачных попыток в минуту для пары «e-mail + IP»
        $key = 'login:'.mb_strtolower($data['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $sec = RateLimiter::availableIn($key);
            return back()->withErrors(['email' => "Слишком много попыток. Повторите через {$sec} с."])->onlyInput('email');
        }

        if (! Auth::attempt($data, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            return back()->withErrors(['email' => 'Неверный e-mail или пароль.'])->onlyInput('email');
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'last_name' => 'required|string|max:60',
            'first_name' => 'required|string|max:60',
            'patronymic' => 'nullable|string|max:60',
            'birth_date' => 'required|date|before:today',
            'city' => 'required|string|max:80',
            'email' => 'required|email|max:120|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => trim($data['last_name'].' '.$data['first_name']),
                'email' => $data['email'],
                'password' => $data['password'], // хэшируется кастом 'hashed'
                'role' => 'user',
            ]);
            Player::create([
                'user_id' => $user->id,
                'last_name' => $data['last_name'],
                'first_name' => $data['first_name'],
                'patronymic' => $data['patronymic'] ?? null,
                'birth_date' => $data['birth_date'],
                'city' => $data['city'],
            ]);
            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('home')->with('ok', 'Регистрация выполнена. Добро пожаловать!');
    }

    public function showPassword()
    {
        return view('auth.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:6|confirmed|different:current_password',
        ]);
        $request->user()->update(['password' => $data['password']]);
        $request->session()->regenerate();
        return redirect()->route('home')->with('ok', 'Пароль изменён.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
