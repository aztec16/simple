@extends('layouts.app')

@section('header')
<header class="d-flex align-items-center justify-content-center">
    <a href="/" class="m-2 text-decoration-none text-light">
        <h1 class="mb-0"><b>simple</b></h1>
    </a>
</header>
@endsection

@section('main')

<main class="d-flex flex-column flex-grow-1 justify-content-center align-items-center">
    <form method="POST" action="{{route('login')}}" class="d-flex flex-column align-items-center">
        @csrf
        <h2 class="m-2 text-light" aria-label="Форма входа">Логин</h2>

        <div class="m-2 w-100 d-flex flex-column justify-content-center">
            <input id="email" type="email" placeholder="Почта" class="m-2 w-auto bg-dark text-light form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            @error('email')
            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="m-2 w-100 d-flex flex-column justify-content-center">
            <input id="password" placeholder="Пароль" type="password" class="m-2 w-auto bg-dark text-light form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
            @error('password')
            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="m-2 form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="remember">Запомнить меня</label>
        </div>

        <div class="m-2 w-100 d-flex justify-content-between align-items-center w-50">
            <a class="text-light text-decoration-none" href="{{ route('password.request') }}">Забыл пароль</a>
            <button type="submit" class="btn btn-outline-light">Войти</button>
        </div>
    </form>
</main>
@endsection
