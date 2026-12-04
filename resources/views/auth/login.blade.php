@extends('layout')
@section('title', 'Вход')
@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-5">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="mb-4">Вход</h1>
                    <form method="post" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label">Логин</label>
                            <input type="text" class="form-control" id="login" name="login" value="{{ old('login') }}"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Войти</button>
                    </form>
                    <p class="mt-3 mb-0"><a href="{{ route('register') }}">Еще не зарегистрированы? Регистрация</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection
