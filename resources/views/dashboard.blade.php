@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Halo, {{ auth()->user()->name }}</h1>
    <div class="alert ok">Login berhasil. Kamu sedang berada di sesi yang aman.</div>
    <p class="sub">Password akunmu tersimpan terenkripsi di database dan tidak ditampilkan di halaman mana pun.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection
