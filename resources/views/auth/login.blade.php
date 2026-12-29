{{--
  Halaman Login (dipakai bersama oleh Pelanggan & Admin)
  Route  : GET /login (name: login) & GET /admin/login (name: admin.login)
  Proses : POST /login (name: login.post) -> AuthController@login
  Plugin : Bootstrap Icons
--}}
@extends('layout')
@section('title', $title . ' — Salon Melati')

@section('content')
  <div class="card card-narrow">
    <h1>{{ $title }}</h1>
    <p class="subtitle">Masuk menggunakan email dan password akun Anda.</p>

    <form method="post" action="{{ route('login.post') }}">
      @csrf
      <div class="form-group">
        <label for="email">Email</label>
        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required autofocus>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input class="form-control" id="password" type="password" name="password" placeholder="Masukkan password" required>
      </div>

      <button class="btn btn-block" type="submit">
        <i class="bi bi-box-arrow-in-right"></i> Masuk
      </button>
    </form>

    <p class="text-muted" style="margin: 14px 0 0; font-size: 0.9rem;">
      Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
  </div>
@endsection
