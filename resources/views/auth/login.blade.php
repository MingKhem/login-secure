@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>
    <p class="sub">Masuk untuk melanjutkan.</p>

    @if (session('status'))
        <div class="alert ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" autocomplete="off">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>

    <p class="foot">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
