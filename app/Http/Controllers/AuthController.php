<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController
{
    public function register(Request $request)
    {

        $data = $request->validate([
            'login' => ['required', 'string', 'min:6', 'alpha_num', 'unique:users,login'],
            'password' => ['bail', 'required', 'string', 'min:8'],
            'full_name' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?(?=(?:[^0-9]*[0-9]){7,15}[^0-9]*$)[0-9()\s-]+$/D'],
            'email' => ['required', 'email'],
        ], [
            'login.regex' => 'Логин должен содержать латинские буквы и цифры.',
            'login.unique' => 'Этот логин уже занят.',
            'phone.regex' => 'Введите корректный номер телефона.',
        ]);
        Auth::login(User::create($data));
        return redirect()->route('applications.index')->with('success', 'Вы успешно зарегистрировались');
    }
    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required'],
            'password' => ['required']
        ]);
        if (!Auth::attempt($data)) {
            return back()->withErrors(['login' => 'Неверный логин или пароль.'])->onlyInput('login');
        }
        return redirect()->route($request->user()->is_admin ? 'admin.index' : 'applications.index');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
