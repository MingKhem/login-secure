@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Buat Akun</h1>
    <p class="sub">Password akan disimpan terenkripsi di database.</p>

    @if ($errors->any())
        <div class="alert error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" autocomplete="off">
        @csrf

        <label for="name">Nama</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="100">

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password (min. 8 karakter)</label>
        <input id="password" type="password" name="password" required minlength="8">

        <label for="password_confirmation">Ulangi password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8">

        <button type="submit">Daftar</button>
    </form>

    <p class="foot">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
@endsection
