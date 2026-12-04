@extends('layout')
@section('title', 'Регистрация')
@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="mb-4">Регистрация</h1>
                    <form method="post" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label">Логин</label>
                            <input type="text" class="form-control" id="login" name="login" value="{{ old('login') }}"
                                   minlength="6" required>
                            <div class="form-text">Латинские буквы и цифры, минимум 6 символов.</div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8"
                                   required>
                            <div class="form-text">Минимум 8 символов.</div>
                        </div>
                        <div class="mb-3">
                            <label for="full_name" class="form-label">ФИО</label>
                            <input type="text" class="form-control" id="full_name" name="full_name"
                                   value="{{ old('full_name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Номер телефона</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}"
                                   placeholder="+7 (900) 000-00-00" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
                    </form>
                    <p class="mt-3 mb-0"><a href="{{ route('login') }}">Уже зарегистрированы? Вход</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection
