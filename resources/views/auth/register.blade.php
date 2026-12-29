{{--
  Halaman Daftar Akun Pelanggan
  Route  : GET /daftar (name: register) & POST /daftar -> AuthController@register
  Plugin : Bootstrap Icons
--}}
@extends('layout')
@section('title', 'Daftar Akun — Salon Melati')

@section('content')
  <div class="card card-narrow">
    <h1>Daftar akun</h1>
    <p class="subtitle">Buat akun pelanggan baru untuk mulai memesan jadwal.</p>

    <form method="post" action="{{ route('register') }}">
      @csrf
      <div class="form-group">
        <label for="name">Nama</label>
        <input class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password (minimal 8 karakter)</label>
        <input class="form-control" id="password" type="password" name="password" required>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Ulangi password</label>
        <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required>
      </div>

      <button class="btn btn-block" type="submit">
        <i class="bi bi-person-plus"></i> Daftar
      </button>
    </form>

    <p class="text-muted" style="margin: 14px 0 0; font-size: 0.9rem;">
      Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
  </div>
@endsection
