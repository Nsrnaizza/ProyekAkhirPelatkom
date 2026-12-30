{{--
  Halaman Daftar Akun Pelanggan
  Route  : GET /daftar (name: register) & POST /daftar -> AuthController@register
  Plugin : Bootstrap Icons (ikon checklist, mata password, & tombol daftar)
--}}
@extends('layout')
@section('title', 'Daftar Akun — Salon Melati')

@section('content')
  <div class="auth-box">
    {{-- Panel Kiri: Foto salon & ringkasan manfaat akun --}}
    <aside class="auth-aside">
      <div>
        <img class="auth-aside-img" src="{{ asset('images/salon-melati.jpg') }}" alt="Suasana Salon Melati">
      </div>

      <div>
        <h2>Bergabung di Salon Melati</h2>
        <p>Buat akun pelanggan untuk memesan jadwal perawatan secara online tanpa antre.</p>
        <ul class="auth-list">
          <li><i class="bi bi-check-circle"></i> Pilih jam sesi 09:00 – 17:00 WIB</li>
          <li><i class="bi bi-check-circle"></i> Unduh bukti reservasi PDF</li>
          <li><i class="bi bi-check-circle"></i> Kelola &amp; batalkan reservasi kapan saja</li>
        </ul>
      </div>
    </aside>

    {{-- Panel Kanan: Formulir pendaftaran --}}
    <div class="auth-main">
      <h1>Daftar akun</h1>
      <p class="subtitle">Lengkapi data di bawah ini untuk membuat akun baru.</p>

      {{-- Form pendaftaran akun pelanggan baru: dikirim ke AuthController@register --}}
      <form method="post" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
          <label for="name">Nama lengkap</label>
          <input class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Sari Melati" required autofocus>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
        </div>

        {{-- Input password & konfirmasi password (wajib sama, min. 8 karakter) --}}
        <div class="form-row">
          <div class="form-group">
            <label for="password">Password</label>
            <div class="pwd-wrap">
              <input class="form-control" id="password" type="password" name="password" placeholder="Min. 8 karakter" required>
              <button type="button" class="pwd-toggle" data-toggle-pwd aria-label="Lihat password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="form-group">
            <label for="password_confirmation">Ulangi password</label>
            <div class="pwd-wrap">
              <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" placeholder="Ketik ulang" required>
              <button type="button" class="pwd-toggle" data-toggle-pwd aria-label="Lihat ulangi password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
        </div>

        <span class="hint" style="margin: -6px 0 16px;">Password minimal 8 karakter.</span>

        <button class="btn btn-block" type="submit">
          <i class="bi bi-person-plus"></i> Daftar Sekarang
        </button>
      </form>

      <p class="text-muted" style="margin: 16px 0 0; font-size: 0.9rem; text-align: center;">
        Sudah punya akun? <a href="{{ route('login') }}"><strong>Masuk di sini</strong></a>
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
