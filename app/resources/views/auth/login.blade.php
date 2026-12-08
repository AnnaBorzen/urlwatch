@extends('layouts.app')

@section('title', 'Вход — Collector')

@section('content')
    <h1>Вход</h1>

    <form method="POST" action="{{ route('login') }}" class="card">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">

        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="password">Пароль</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">

        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <label class="checkbox" for="remember">
            <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
            Запомнить меня
        </label>

        <button type="submit" class="button">Войти</button>
    </form>
@endsection
