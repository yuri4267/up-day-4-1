<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Учусь.РФ</title>
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Учусь.РФ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Меню">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.index') }}">Панель
                                администратора</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('applications.index') }}">Личный
                                кабинет</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('applications.create') }}">Оформить
                                заявку</a></li>
                    @endif
                @else
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('login') }}">Вход</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('register') }}">Регистрация</a>
                    </li>
                @endauth
            </ul>
            @auth
                <form action="{{ route('logout') }}" method="post" class="d-flex">
                    @csrf
                    <button class="btn btn-outline-light" type="submit">Выйти</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
<script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
</body>
</html>
