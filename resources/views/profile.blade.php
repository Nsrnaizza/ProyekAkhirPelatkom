{{--
  Halaman Profil Pengguna (User & Admin)
  Route  : GET /profil (name: profile) -> AuthController@profile
  Akses  : Wajib login (middleware auth)
  Plugin : Bootstrap Icons
--}}
@extends('layout')
@section('title', 'Profil Saya — Salon Melati')

@section('content')
  {{-- Header halaman profil & tombol pintas sesuai peran (Admin / Pelanggan) --}}
  <div class="page-head">
    <div>
      <h1>Profil saya</h1>
      <p>Informasi akun dan pintasan aktivitas Anda di Salon Melati.</p>
    </div>
    @if($user->isAdmin())
      <a class="btn" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
      </a>
    @else
      <a class="btn" href="{{ route('booking.create') }}">
        <i class="bi bi-calendar-plus"></i> Pesan Jadwal
      </a>
    @endif
  </div>

  <div class="profile-grid">
    {{-- Kolom Kiri: Ringkasan Akun & Tombol Keluar --}}
    <aside class="card profile-summary">
      <div class="profile-avatar" aria-hidden="true">
        {{ strtoupper(substr($user->name, 0, 1)) }}
      </div>
      <h2 style="margin-bottom: 2px;">{{ $user->name }}</h2>
      <p class="profile-email">{{ $user->email }}</p>
      <span class="badge {{ $user->isAdmin() ? 'badge-selesai' : 'badge-dikonfirmasi' }}">
        {{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}
      </span>

      <div class="profile-actions">
        <a class="btn btn-outline btn-block" href="{{ route('home') }}">
          <i class="bi bi-house"></i> Kembali ke Home
        </a>
        <form method="post" action="{{ route('logout') }}" style="margin: 0;">
          @csrf
          <button class="btn btn-danger btn-block" type="submit">
            <i class="bi bi-box-arrow-right"></i> Keluar
          </button>
        </form>
      </div>
    </aside>

    {{-- Kolom Kanan: Detail Akun & Pintasan Menu --}}
    <div>
      {{-- Kartu detail informasi akun dari variabel $user & $totalBookings --}}
      <section class="card">
        <h2 style="margin-bottom: 10px;">Detail akun</h2>
        <ul class="detail-list">
          <li>
            <span>Nama lengkap</span>
            <strong>{{ $user->name }}</strong>
          </li>
          <li>
            <span>Alamat email</span>
            <strong>{{ $user->email }}</strong>
          </li>
          <li>
            <span>Peran akun</span>
            <strong>{{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}</strong>
          </li>
          <li>
            <span>Tanggal bergabung</span>
            <strong>{{ $user->created_at ? $user->created_at->format('d-m-Y') : '-' }}</strong>
          </li>
          @if(! $user->isAdmin())
            <li>
              <span>Total reservasi</span>
              <strong>{{ $totalBookings }}</strong>
            </li>
          @endif
        </ul>
      </section>

      {{-- Kartu pintasan menu: isi link dibedakan antara Admin dan Pelanggan --}}
      <section class="card">
        <h2 style="margin-bottom: 4px;">Pintasan menu</h2>
        <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 10px;">Akses cepat ke halaman yang sering digunakan.</p>

        <div class="quick-links">
          @if($user->isAdmin())
            <a class="quick-link" href="{{ route('admin.dashboard') }}">
              <span><i class="bi bi-speedometer2"></i> Dashboard &amp; Daftar Reservasi</span>
              <i class="bi bi-chevron-right"></i>
            </a>
            <a class="quick-link" href="{{ route('services.index') }}">
              <span><i class="bi bi-gear"></i> Kelola Layanan</span>
              <i class="bi bi-chevron-right"></i>
            </a>
            <a class="quick-link" href="{{ route('services.create') }}">
              <span><i class="bi bi-plus-circle"></i> Tambah Layanan Baru</span>
              <i class="bi bi-chevron-right"></i>
            </a>
          @else
            <a class="quick-link" href="{{ route('booking.index') }}">
              <span><i class="bi bi-ticket-perforated"></i> Riwayat Reservasi Saya ({{ $totalBookings }})</span>
              <i class="bi bi-chevron-right"></i>
            </a>
            <a class="quick-link" href="{{ route('booking.create') }}">
              <span><i class="bi bi-calendar-plus"></i> Pesan Jadwal Baru</span>
              <i class="bi bi-chevron-right"></i>
            </a>
            <a class="quick-link" href="{{ route('catalog') }}">
              <span><i class="bi bi-scissors"></i> Lihat Daftar Layanan</span>
              <i class="bi bi-chevron-right"></i>
            </a>
          @endif
        </div>
      </section>
    </div>
  </div>
@endsection
