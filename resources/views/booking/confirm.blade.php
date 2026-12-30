{{--
  Halaman Konfirmasi Pemesanan (CREATE tahap 2)
  Route  : POST /reservasi/konfirmasi (name: booking.confirm) -> BookingController@confirm
  Submit : POST /reservasi (name: booking.store) -> BookingController@store
  Plugin : Bootstrap Icons
--}}
@extends('layout')
@section('title', 'Konfirmasi Pemesanan — Salon Melati')

@section('content')
  @php
    // Pilih gambar thumbnail layanan sesuai kata kunci nama layanan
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

    // Susun daftar rincian pemesan & jadwal untuk ditampilkan di tabel ringkasan
    $rows = [
      'Nama pemesan'      => $data['customer_name'],
      'No. HP / WhatsApp' => $data['phone'],
      'Tanggal kunjungan' => date('d-m-Y', strtotime($data['date'])),
      'Jam sesi'          => $data['time'] . ' WIB',
      'Catatan'           => filled($data['note'] ?? null) ? $data['note'] : '-',
    ];
  @endphp

  <div class="confirm-wrap">
    {{-- Penanda tahapan pemesanan --}}
    <div class="steps-mini" aria-label="Tahapan pemesanan">
      <span class="is-done"><i class="bi bi-check-circle-fill"></i> 1. Pilih Jadwal</span>
      <i class="bi bi-chevron-right"></i>
      <span class="is-active"><i class="bi bi-2-circle-fill"></i> Konfirmasi</span>
      <i class="bi bi-chevron-right"></i>
      <span><i class="bi bi-3-circle"></i> Tiket</span>
    </div>

    <div class="card">
      <h1 style="margin-bottom: 4px;">Konfirmasi pemesanan</h1>
      <p class="subtitle">Periksa kembali detail layanan dan jadwal Anda sebelum disimpan.</p>

      {{-- Ringkasan layanan terpilih --}}
      <div class="confirm-service">
        <div class="confirm-service-left">
          <img class="confirm-thumb" src="{{ asset($img) }}" alt="{{ $service->name }}">
          <div>
            <strong style="color: var(--primary); display: block;">{{ $service->name }}</strong>
            <span class="text-muted" style="font-size: 0.85rem;">
              <i class="bi bi-clock"></i> {{ $service->duration }} menit
            </span>
          </div>
        </div>
        <strong class="price">Rp{{ number_format($service->price, 0, ',', '.') }}</strong>
      </div>

      {{-- Detail pemesan & jadwal --}}
      <ul class="detail-list">
        @foreach($rows as $label => $value)
          <li>
            <span>{{ $label }}</span>
            <strong>{{ $value }}</strong>
          </li>
        @endforeach
      </ul>

      <div class="summary-total">
        <span>Total tagihan</span>
        <strong>Rp{{ number_format($service->price, 0, ',', '.') }}</strong>
      </div>

      <div class="alert alert-info" style="margin: 16px 0 18px;">
        <i class="bi bi-wallet2"></i>
        Pembayaran dilakukan langsung di salon saat jadwal perawatan.
      </div>

      {{-- Form tersembunyi untuk menyimpan reservasi secara permanen ke BookingController@store --}}
      <form method="post" action="{{ route('booking.store') }}">
        @csrf
        @foreach($data as $name => $value)
          <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endforeach

        <div class="actions" style="justify-content: space-between;">
          <button class="btn btn-outline" type="button" onclick="history.back()">
            <i class="bi bi-arrow-left"></i> Ubah Data
          </button>
          <button class="btn" type="submit">
            <i class="bi bi-check-lg"></i> Konfirmasi Pesanan
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
