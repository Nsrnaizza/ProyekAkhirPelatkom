{{--
  Halaman Konfirmasi Pemesanan (CREATE tahap 2)
  Route  : POST /reservasi/konfirmasi (name: booking.confirm) -> BookingController@confirm
  Submit : POST /reservasi (name: booking.store) -> BookingController@store
  Plugin : Bootstrap Icons
--}}
@extends('layout')
@section('title', 'Konfirmasi Pemesanan — Salon Melati')

@section('content')
  <div class="card card-narrow">
    <h1>Konfirmasi pemesanan</h1>
    <p class="subtitle">Periksa kembali data reservasi Anda sebelum disimpan.</p>

    @php
      $rows = [
        'Nama'    => $data['customer_name'],
        'No. HP'  => $data['phone'],
        'Layanan' => $service->name,
        'Tanggal' => date('d-m-Y', strtotime($data['date'])),
        'Jam'     => $data['time'],
        'Catatan' => filled($data['note'] ?? null) ? $data['note'] : '-',
        'Total'   => 'Rp' . number_format($service->price, 0, ',', '.'),
      ];
    @endphp

    <ul class="detail-list" style="margin-bottom: 18px;">
      @foreach($rows as $label => $value)
        <li>
          <span>{{ $label }}</span>
          <strong>{{ $value }}</strong>
        </li>
      @endforeach
    </ul>

    <div class="alert alert-info">
      Pembayaran dilakukan langsung di salon saat jadwal perawatan.
    </div>

    <form method="post" action="{{ route('booking.store') }}">
      @csrf
      @foreach($data as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
      @endforeach
      <div class="actions">
        <button class="btn" type="submit"><i class="bi bi-check-lg"></i> Konfirmasi Pesanan</button>
        <button class="btn btn-outline" type="button" onclick="history.back()">Ubah Data</button>
      </div>
    </form>
  </div>
@endsection
