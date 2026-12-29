{{--
  Halaman Profil Pengguna (User & Admin)
  Route  : GET /profil (name: profile) -> AuthController@profile
  Akses  : Wajib login (middleware auth)
  Plugin : Bootstrap Icons
--}}
@extends('layout')
@section('title', 'Profil Saya — Salon Melati')

@section('content')
  <div class="card card-narrow">
    <div class="profile-head">
      <i class="bi bi-person-circle profile-icon"></i>
      <div>
        <h1 style="margin: 0;">{{ $user->name }}</h1>
        <span class="badge {{ $user->isAdmin() ? 'badge-selesai' : 'badge-dikonfirmasi' }}">
          {{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}
        </span>
      </div>
    </div>

    <ul class="detail-list" style="margin-bottom: 18px;">
      <li>
        <span>Nama</span>
        <strong>{{ $user->name }}</strong>
      </li>
      <li>
        <span>Email</span>
        <strong>{{ $user->email }}</strong>
      </li>
      <li>
        <span>Peran</span>
        <strong>{{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}</strong>
      </li>
      <li>
        <span>Bergabung</span>
        <strong>{{ $user->created_at ? $user->created_at->format('d-m-Y') : '-' }}</strong>
      </li>
      @if(! $user->isAdmin())
        <li>
          <span>Total reservasi</span>
          <strong>{{ $totalBookings }}</strong>
        </li>
      @endif
    </ul>

    <div class="actions">
      @if($user->isAdmin())
        <a class="btn btn-dark" href="{{ route('admin.dashboard') }}">
          <i class="bi bi-speedometer2"></i> Dashboard Admin
        </a>
      @else
        <a class="btn btn-dark" href="{{ route('booking.index') }}">
          <i class="bi bi-ticket-perforated"></i> Reservasi Saya
        </a>
      @endif
      <a class="btn btn-outline" href="{{ route('home') }}">Home</a>
      <form method="post" action="{{ route('logout') }}" style="margin: 0 0 0 auto;">
        @csrf
        <button class="btn btn-danger" type="submit">
          <i class="bi bi-box-arrow-right"></i> Keluar
        </button>
      </form>
    </div>
  </div>
@endsection
