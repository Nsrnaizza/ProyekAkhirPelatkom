<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Salon Melati')</title>

  {{-- =====================================================================
       CSS PLUGIN (memerlukan koneksi internet / CDN)
       1. Bootstrap Icons : ikon di navbar, tombol, judul, dan tabel
       2. AOS             : animasi muncul (data-aos) di halaman home
       3. Flatpickr       : kalender tanggal di booking/create.blade.php
       4. Tom Select      : dropdown cari layanan di booking/create.blade.php
       ===================================================================== --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css">

  {{-- Stylesheet utama aplikasi (tanpa perlu npm run build) --}}
  <link rel="stylesheet" href="{{ asset('css/salon.css') }}?v={{ file_exists(public_path('css/salon.css')) ? filemtime(public_path('css/salon.css')) : '1' }}">
</head>
<body>
  {{-- Navigasi Utama --}}
  <header class="navbar">
    <div class="container nav-inner">
      <a class="brand" href="{{ route('home') }}">
        {{-- PLUGIN Bootstrap Icons: ikon bunga --}}
        <i class="bi bi-flower1"></i> Salon Melati
      </a>

      <nav class="nav-links" aria-label="Menu utama">
        <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
          <i class="bi bi-house"></i> Home
        </a>
        <a class="{{ request()->routeIs('catalog') ? 'active' : '' }}" href="{{ route('catalog') }}">
          <i class="bi bi-scissors"></i> Layanan
        </a>

        @auth
          @if(auth()->user()->isAdmin())
            {{-- Menu khusus Admin --}}
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
              <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="{{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
              <i class="bi bi-gear"></i> Kelola Layanan
            </a>
          @else
            {{-- Menu khusus Pelanggan --}}
            <a class="{{ request()->routeIs('booking.create') ? 'active' : '' }}" href="{{ route('booking.create') }}">
              <i class="bi bi-calendar-plus"></i> Pesan
            </a>
            <a class="{{ request()->routeIs('booking.index') ? 'active' : '' }}" href="{{ route('booking.index') }}">
              <i class="bi bi-ticket-perforated"></i> Reservasi Saya
            </a>
          @endif

          {{-- Profil & nama user yang sedang login --}}
          <a class="nav-user {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}" title="Lihat profil {{ auth()->user()->name }}">
            <i class="bi bi-person-circle"></i>
            <span>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</span>
            @if(auth()->user()->isAdmin())
              <small class="nav-role">Admin</small>
            @endif
          </a>

          <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
          </form>
        @else
          {{-- Menu untuk pengunjung yang belum login --}}
          <span class="nav-sep" aria-hidden="true"></span>
          <a class="{{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </a>
          <a class="{{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
            <i class="bi bi-person-plus"></i> Daftar
          </a>
          <a class="{{ request()->routeIs('admin.login') ? 'active' : '' }}" href="{{ route('admin.login') }}">
            <i class="bi bi-shield-lock"></i> Admin
          </a>
        @endauth
      </nav>
    </div>
  </header>

  {{-- Isi Halaman --}}
  <main>
    <div class="container">
      {{-- Pesan error validasi Laravel --}}
      @if($errors->any())
        <div class="alert alert-error" role="alert">
          <i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}
        </div>
      @endif

      @yield('content')
    </div>
  </main>

  <footer class="footer">
    <div class="container">
      &copy; {{ date('Y') }} Salon Melati &bull; Jam sesi 09:00 – 17:00 WIB &bull; Pembayaran di salon
    </div>
  </footer>

  {{-- =====================================================================
       5. SweetAlert2 : pop-up notifikasi sukses/gagal & konfirmasi hapus
       6. AOS         : animasi muncul (dipakai di home.blade.php)
       7. Flatpickr   : kalender tanggal (dipakai di booking/create.blade.php)
       8. Tom Select  : select searchable (dipakai di booking/create.blade.php)
       9. IMask       : mask input No. HP (dipakai di booking/create.blade.php)
       10. Chart.js   : grafik batang status (dipakai di admin/dashboard.blade.php)
       ===================================================================== --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/imask@7.6.1/dist/imask.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <script>
    // PLUGIN SweetAlert2: tampilkan pesan flash session('success') / session('error')
    @if(session('success'))
      if (window.Swal) Swal.fire('Berhasil', @json(session('success')), 'success');
    @endif
    @if(session('error'))
      if (window.Swal) Swal.fire('Gagal', @json(session('error')), 'error');
    @endif

    // PLUGIN AOS: aktifkan animasi pada elemen yang memiliki atribut data-aos
    if (window.AOS) AOS.init({ once: true });

    // PLUGIN Flatpickr: aktifkan kalender pada input tanggal di booking/create.blade.php
    const dateInput = document.querySelector('input[name="date"]:not([type="hidden"])');
    if (dateInput && window.flatpickr) {
      flatpickr(dateInput, {
        minDate: dateInput.min,
        altInput: true,
        altFormat: 'd-m-Y',
        disableMobile: true,
        altInputClass: 'form-control'
      });
    }

    // PLUGIN Tom Select: aktifkan pencarian pada dropdown layanan di booking/create.blade.php
    const serviceSelect = document.querySelector('select[name="service_id"]');
    if (serviceSelect && window.TomSelect) {
      new TomSelect(serviceSelect);
    }

    // PLUGIN IMask: batasi input No. HP hanya angka dan tanda + di depan (booking/create.blade.php)
    const phoneInput = document.querySelector('input[type="tel"]');
    if (phoneInput && window.IMask) {
      IMask(phoneInput, { mask: /^\+?\d{0,14}$/ });
    }

    // PLUGIN Chart.js: gambar grafik batang reservasi per status dengan warna berbeda per status
    const chartEl = document.getElementById('chart');
    if (chartEl && window.Chart) {
      const summary = JSON.parse(chartEl.dataset.summary);
      const barColors = {
        menunggu: '#d99b26',
        dikonfirmasi: '#1f7a58',
        selesai: '#2b6cb0',
        batal: '#c53030'
      };
      const labels = Object.keys(summary);
      new Chart(chartEl, {
        type: 'bar',
        data: {
          labels: labels.map(s => s.charAt(0).toUpperCase() + s.slice(1)),
          datasets: [{
            label: 'Jumlah reservasi',
            data: Object.values(summary),
            backgroundColor: labels.map(s => barColors[s] || '#173f35'),
            borderRadius: 6,
            maxBarThickness: 54
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false }
          },
          scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e6ece9' } }
          }
        }
      });
    }
  </script>

  {{-- Tempat script tambahan dari halaman tertentu (mis. konfirmasi hapus) --}}
  @stack('scripts')
</body>
</html>
