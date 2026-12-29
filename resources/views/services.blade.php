{{--
  Halaman Katalog Layanan (Publik)
  Route  : GET /layanan (name: catalog) -> ServiceController@catalog
  Plugin : Bootstrap Icons (ikon tombol & durasi)
  Gambar : Otomatis memilih foto di public/images/services/ sesuai nama layanan,
           dengan gambar cadangan public/images/salon-melati.jpg untuk layanan baru.
--}}
@extends('layout')
@section('title', 'Daftar Layanan — Salon Melati')

@section('content')
  <div class="page-head">
    <div>
      <h1>Daftar layanan</h1>
      <p>Menampilkan {{ $services->count() }} layanan aktif beserta harga dan durasi.</p>
    </div>
    <a class="btn" href="{{ route('booking.create') }}">
      <i class="bi bi-calendar-plus"></i> Pesan Jadwal
    </a>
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

      <article class="service-card">
        <div>
          <img class="service-img" src="{{ asset($img) }}" alt="{{ $service->name }}">
          <h3>{{ $service->name }}</h3>
          <p>{{ $service->description }}</p>
        </div>
        <div>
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
      <div class="card" style="grid-column: 1 / -1;">
        <p class="text-muted" style="margin: 0;">Belum ada layanan yang tersedia.</p>
      </div>
    @endforelse
  </div>
@endsection
