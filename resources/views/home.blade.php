{{--
  Halaman Beranda (Home)
  Route  : GET / (name: home) -> ServiceController@home
  Plugin :
    - AOS (atribut data-aos="fade-up" pada hero & kartu layanan)
    - Bootstrap Icons (ikon pada info singkat, tombol, & durasi)
--}}
@extends('layout')
@section('title', 'Home — Salon Melati')

@section('content')
  {{-- Banner iklan promo ala marketplace (slider utama + 2 banner samping) --}}
  <section class="promo-wrap" data-aos="fade-up" aria-label="Banner promo Salon Melati">
    {{-- Slider Utama: berisi 3 slide promo yang berganti otomatis --}}
    <div class="promo-slider" id="promoSlider">
      <div class="promo-track" id="promoTrack">
        {{-- Slide 1: Ajakan reservasi utama --}}
        <div class="promo-slide">
          <img src="{{ asset('images/salon-melati.jpg') }}" alt="Interior Salon Melati">
          <div class="promo-overlay">
            <span class="promo-tag">Tanpa Antre</span>
            <h1>Waktunya merawat diri di Salon Melati</h1>
            <p>Pilih layanan, tentukan jam kunjungan 09:00–17:00 WIB, dan bayar langsung di salon.</p>
            <a class="btn" href="{{ route('booking.create') }}">
              <i class="bi bi-calendar-plus"></i> Pesan Sekarang
            </a>
          </div>
        </div>

        {{-- Slide 2: Sorotan layanan Creambath --}}
        <div class="promo-slide">
          <img src="{{ asset('images/services/creambath.jpg') }}" alt="Perawatan Creambath">
          <div class="promo-overlay">
            <span class="promo-tag">Favorit Pelanggan</span>
            <h2>Creambath &amp; Pijat Kepala Rileks</h2>
            <p>Segarkan rambut dan kulit kepala setelah aktivitas seharian. Mulai Rp85.000.</p>
            <a class="btn" href="{{ route('catalog') }}">
              <i class="bi bi-scissors"></i> Lihat Layanan
            </a>
          </div>
        </div>

        {{-- Slide 3: Sorotan layanan Manicure & Pedicure --}}
        <div class="promo-slide">
          <img src="{{ asset('images/services/manicure-pedicure.jpg') }}" alt="Manicure & Pedicure">
          <div class="promo-overlay">
            <span class="promo-tag">Perawatan Kuku</span>
            <h2>Manicure &amp; Pedicure Rapi</h2>
            <p>Tampil percaya diri dengan perawatan kuku tangan dan kaki bersama terapis kami.</p>
            <a class="btn" href="{{ route('booking.create') }}">
              <i class="bi bi-ticket-perforated"></i> Ambil Slot Hari Ini
            </a>
          </div>
        </div>
      </div>

      {{-- Tombol navigasi geser kiri & kanan --}}
      <button type="button" class="promo-arrow promo-prev" id="promoPrev" aria-label="Banner sebelumnya">
        <i class="bi bi-chevron-left"></i>
      </button>
      <button type="button" class="promo-arrow promo-next" id="promoNext" aria-label="Banner berikutnya">
        <i class="bi bi-chevron-right"></i>
      </button>

      {{-- Indikator titik untuk melompat ke slide tertentu --}}
      <div class="promo-dots" id="promoDots" aria-label="Pilih slide">
        <button type="button" class="promo-dot is-active" data-index="0" aria-label="Slide 1"></button>
        <button type="button" class="promo-dot" data-index="1" aria-label="Slide 2"></button>
        <button type="button" class="promo-dot" data-index="2" aria-label="Slide 3"></button>
      </div>
    </div>

    {{-- 2 Mini Banner Samping --}}
    <div class="promo-side">
      <a class="promo-mini" href="{{ route('catalog') }}">
        <img src="{{ asset('images/services/potong-rambut.jpg') }}" alt="Potong Rambut">
        <div class="promo-mini-overlay">
          <strong>Potong &amp; Styling Rambut</strong>
          <span>Mulai Rp60.000 &bull; Lihat katalog &rarr;</span>
        </div>
      </a>
      <a class="promo-mini" href="{{ route('booking.create') }}">
        <img src="{{ asset('images/services/creambath.jpg') }}" alt="Reservasi Online">
        <div class="promo-mini-overlay">
          <strong>Tiket PDF Instan</strong>
          <span>5 sesi/hari &bull; Pesan jadwal &rarr;</span>
        </div>
      </a>
    </div>
  </section>

  {{-- Daftar maksimal 3 layanan aktif dari database --}}
  <section class="home-section">
    <div class="page-head">
      <div>
        <h2>Layanan pilihan</h2>
        <p>Beberapa perawatan yang paling sering dipesan pelanggan.</p>
      </div>
      <a class="btn btn-outline btn-sm" href="{{ route('catalog') }}">Lihat Semua</a>
    </div>

    <div class="grid-3">
      @forelse($services as $service)
        @php
          // Tentukan gambar layanan berdasarkan kata kunci nama layanan
          $lower = strtolower($service->name);
          if (str_contains($lower, 'potong') || str_contains($lower, 'rambut')) {
            $img = 'images/services/potong-rambut.jpg';
          } elseif (str_contains($lower, 'cream') || str_contains($lower, 'spa')) {
            $img = 'images/services/creambath.jpg';
          } elseif (str_contains($lower, 'mani') || str_contains($lower, 'pedi') || str_contains($lower, 'kuku')) {
            $img = 'images/services/manicure-pedicure.jpg';
          } else {
            $img = 'images/salon-melati.jpg';
          }
        @endphp

        {{-- Kartu layanan: PLUGIN AOS (data-aos="fade-up") untuk animasi muncul --}}
        <article class="service-card" data-aos="fade-up">
          <div>
            <img class="service-img" src="{{ asset($img) }}" alt="{{ $service->name }}">
            <h3>{{ $service->name }}</h3>
            <p>{{ \Illuminate\Support\Str::limit($service->description, 90) }}</p>
          </div>
          <div>
            {{-- Harga & durasi layanan, diikuti tombol langsung ke form pesan --}}
            <div class="service-meta" style="margin-bottom: 10px;">
              <span class="price">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
              <span class="badge"><i class="bi bi-clock"></i> {{ $service->duration }} menit</span>
            </div>
            <a class="btn btn-dark btn-sm btn-block" href="{{ route('booking.create', ['service_id' => $service->id]) }}">
              Pesan Layanan
            </a>
          </div>
        </article>
      @empty
        {{-- Tampilan cadangan bila belum ada layanan aktif di database --}}
        <div class="card" style="grid-column: 1 / -1;">
          <p class="text-muted" style="margin: 0;">Belum ada layanan aktif.</p>
        </div>
      @endforelse
    </div>
  </section>

  {{-- Alur singkat cara reservasi --}}
  <section class="steps-box" data-aos="fade-up">
    <h2>Cara reservasi</h2>
    <div class="steps-grid">
      <div class="step-item">
        <strong>1. Pilih layanan</strong>
        <p>Tentukan jenis perawatan serta lihat estimasi durasi dan biayanya.</p>
      </div>
      <div class="step-item">
        <strong>2. Tentukan jadwal</strong>
        <p>Pilih tanggal kunjungan dan salah satu sesi yang tersedia (09:00–17:00).</p>
      </div>
      <div class="step-item">
        <strong>3. Tunjukkan tiket</strong>
        <p>Simpan atau unduh bukti PDF dan lakukan pembayaran langsung di salon.</p>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  // Slider banner iklan otomatis (geser per 4.5 detik, berhenti saat hover)
  (function () {
    const slider = document.getElementById('promoSlider');
    const track = document.getElementById('promoTrack');
    const dots = document.querySelectorAll('#promoDots .promo-dot');
    const prev = document.getElementById('promoPrev');
    const next = document.getElementById('promoNext');
    if (!slider || !track || !dots.length) return;

    let current = 0;
    const total = dots.length;
    let timer = null;

    function goTo(index) {
      current = (index + total) % total;
      track.style.transform = 'translateX(-' + (current * 100) + '%)';
      dots.forEach((dot, i) => dot.classList.toggle('is-active', i === current));
    }

    function startAuto() {
      timer = setInterval(() => goTo(current + 1), 4500);
    }

    function resetAuto() {
      clearInterval(timer);
      startAuto();
    }

    if (prev) prev.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
    if (next) next.addEventListener('click', () => { goTo(current + 1); resetAuto(); });
    dots.forEach(dot => dot.addEventListener('click', () => { goTo(Number(dot.dataset.index)); resetAuto(); }));

    slider.addEventListener('mouseenter', () => clearInterval(timer));
    slider.addEventListener('mouseleave', startAuto);

    startAuto();
  })();
</script>
@endpush
