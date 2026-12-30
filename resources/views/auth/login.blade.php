{{--
  Halaman Login (dipakai bersama oleh Pelanggan & Admin)
  Route  : GET /login (name: login) & GET /admin/login (name: admin.login)
  Proses : POST /login (name: login.post) -> AuthController@login
  Plugin : Bootstrap Icons (ikon checklist, mata password, & tombol masuk)
--}}
@extends('layout')
@section('title', $title . ' — Salon Melati')

@section('content')
  {{-- Cek apakah halaman dibuka dari URL /admin/login untuk menyesuaikan tampilan --}}
  @php $isAdminPage = request()->is('admin/*'); @endphp

  <div class="auth-box">
    {{-- Panel Kiri: Foto salon & ringkasan akses sesuai peran --}}
    <aside class="auth-aside">
      <div>
        <img class="auth-aside-img" src="{{ asset('images/salon-melati.jpg') }}" alt="Suasana Salon Melati">
      </div>

      <div>
        <h2>{{ $isAdminPage ? 'Portal Pengelola Salon' : 'Selamat Datang Kembali' }}</h2>
        <p>{{ $isAdminPage ? 'Masuk ke panel admin untuk memantau jadwal masuk dan mengelola layanan.' : 'Masuk untuk memesan jadwal perawatan, melihat riwayat, dan mengunduh tiket PDF.' }}</p>
        <ul class="auth-list">
          @if($isAdminPage)
            <li><i class="bi bi-check-circle"></i> Ringkasan &amp; grafik status reservasi</li>
            <li><i class="bi bi-check-circle"></i> Perbarui status reservasi pelanggan</li>
            <li><i class="bi bi-check-circle"></i> Tambah, ubah, dan kelola layanan</li>
          @else
            <li><i class="bi bi-check-circle"></i> Pilih jam sesi 09:00 – 17:00 WIB</li>
            <li><i class="bi bi-check-circle"></i> Unduh bukti tiket reservasi PDF</li>
            <li><i class="bi bi-check-circle"></i> Bayar langsung di salon saat datang</li>
          @endif
        </ul>
      </div>
    </aside>

    {{-- Panel Kanan: Tab Pelanggan/Admin & formulir masuk --}}
    <div class="auth-main">
      {{-- Tab pengalih cepat antara Login Pelanggan dan Login Admin --}}
      <div class="auth-tabs" role="tablist">
        <a href="{{ route('login') }}" class="{{ ! $isAdminPage ? 'is-active' : '' }}">Pelanggan</a>
        <a href="{{ route('admin.login') }}" class="{{ $isAdminPage ? 'is-active' : '' }}">Admin</a>
      </div>

      <h1>{{ $title }}</h1>
      <p class="subtitle">Masuk menggunakan email dan password akun Anda.</p>

      {{-- Form login: mengirim email & password ke AuthController@login --}}
      <form method="post" action="{{ route('login.post') }}">
        @csrf
        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required autofocus>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="pwd-wrap">
            <input class="form-control" id="password" type="password" name="password" placeholder="Masukkan password" required>
            <button type="button" class="pwd-toggle" data-toggle-pwd aria-label="Lihat password">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button class="btn btn-block" type="submit" style="margin-top: 6px;">
          <i class="bi bi-box-arrow-in-right"></i> Masuk
        </button>
      </form>

      <p class="text-muted" style="margin: 16px 0 0; font-size: 0.9rem; text-align: center;">
        @if(! $isAdminPage)
          Belum punya akun? <a href="{{ route('register') }}"><strong>Daftar di sini</strong></a>
        @else
          Bukan admin? <a href="{{ route('login') }}"><strong>Masuk sebagai pelanggan</strong></a>
        @endif
      </p>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  // Toggle lihat / sembunyikan teks password
  document.querySelectorAll('[data-toggle-pwd]').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = btn.closest('.pwd-wrap').querySelector('input');
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
  });
</script>
@endpush
