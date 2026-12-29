{{--
  Halaman Beranda (Home)
  Route  : GET / (name: home) -> ServiceController@home
  Plugin :
    - AOS (atribut data-aos="fade-up" pada judul & kartu layanan)
    - Bootstrap Icons (ikon pada tombol)
--}}
@extends('layout')
@section('title', 'Home — Salon Melati')

@section('content')
  {{-- Ringkasan singkat, tombol pesan & gambar salon --}}
  <section class="card hero-simple" data-aos="fade-up">
    <div>
      <h1>Waktunya merawat diri</h1>
      <p class="subtitle">Pilih layanan, tentukan jadwal, dan datang tanpa antre. Pembayaran dilakukan langsung di salon.</p>
      <div class="actions">
        <a class="btn" href="{{ route('booking.create') }}">
          <i class="bi bi-calendar-plus"></i> Pesan Jadwal
        </a>
        <a class="btn btn-outline" href="{{ route('catalog') }}">
          <i class="bi bi-scissors"></i> Lihat Semua Layanan
        </a>
      </div>
    </div>
    <div>
      <img class="hero-img" src="{{ asset('images/salon-melati.jpg') }}" alt="Suasana interior Salon Melati">
    </div>
  </section>

  {{-- Daftar maksimal 3 layanan aktif dari database --}}
  <div class="page-head">
    <div>
      <h2>Layanan kami</h2>
      <p>Beberapa layanan perawatan yang tersedia saat ini.</p>
    </div>
    <a class="btn btn-outline btn-sm" href="{{ route('catalog') }}">Selengkapnya</a>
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

      <article class="service-card" data-aos="fade-up">
        <div>
          <img class="service-img" src="{{ asset($img) }}" alt="{{ $service->name }}">
          <h3>{{ $service->name }}</h3>
          <p>{{ \Illuminate\Support\Str::limit($service->description, 90) }}</p>
        </div>
        <div class="service-meta">
          <span class="price">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
          <span class="badge">{{ $service->duration }} menit</span>
        </div>
      </article>
    @empty
      <div class="card" style="grid-column: 1 / -1;">
        <p class="text-muted" style="margin: 0;">Belum ada layanan aktif.</p>
      </div>
    @endforelse
  </div>
@endsection
