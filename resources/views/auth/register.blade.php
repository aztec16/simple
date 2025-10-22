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
    <form method="POST" enctype="multipart/form-data" action="{{route("register")}}" class="d-flex flex-column align-items-center">
        @csrf
        <h2 class="m-2 text-light">Регистрация</h2>

        <div class="m-2 w-100 d-flex flex-column justify-content-center">
            <input id="name" type="text" placeholder="Имя" class="m-2 w-auto bg-dark text-light form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
            @error('name')
            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="m-2 w-100 d-flex flex-column justify-content-center">
            <input id="email" type="email" class="m-2 w-auto bg-dark text-light form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')
            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="m-2 w-100 d-flex flex-column justify-content-center">
            <input id="password" type="password" placeholder="Пароль" class="m-2 w-auto bg-dark text-light form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
	        @error('password')
            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
            </span>
            @enderror

        </div>

        <div class="m-2 w-100 d-flex flex-column justify-content-center">
            <input id="password-confirm" type="password" placeholder="Повторите пароль" class="m-2 w-auto bg-dark text-light form-control" name="password_confirmation" required autocomplete="new-password">
        </div>
        <div class="m-2 w-100 d-flex flex-column justify-content-center">
            <input type="file" name="pfp" id="pfp" accept="image/*">
            @error('image')
            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
        <div class="m-2 w-100 d-flex justify-content-center">
           <button type="submit" class="m-2 btn btn-outline-light">Зарегистрироваться</button>
        </div>
    </form>
</main>
@endsection
