{{--
  Halaman Dashboard Admin (READ & UPDATE reservasi)
  Route  : GET /admin (name: admin.dashboard) -> BookingController@dashboard
  Update : PATCH /admin/reservasi/{booking} (name: admin.status) -> BookingController@updateStatus
  Plugin yang aktif di halaman ini:
    - Chart.js        : grafik batang pada <canvas id="chart"> (diinisialisasi di layout.blade.php)
    - SweetAlert2     : notifikasi saat status reservasi berhasil diubah
    - Bootstrap Icons : ikon tombol
--}}
@extends('layout')
@section('title', 'Dashboard Admin — Salon Melati')

@section('content')
  <div class="page-head">
    <div>
      <h1>Dashboard admin</h1>
      <p>Ringkasan reservasi, grafik status, dan manajemen jadwal masuk.</p>
    </div>
    <div class="actions">
      <a class="btn btn-outline" href="{{ route('services.index') }}">
        <i class="bi bi-gear"></i> Kelola Layanan
      </a>
      <a class="btn" href="{{ route('services.create') }}">
        <i class="bi bi-plus-lg"></i> Tambah Layanan
      </a>
    </div>
  </div>

  {{-- Ringkasan jumlah reservasi per status --}}
  <div class="stats-grid">
    @foreach($summary as $status => $count)
      <div class="stat-card">
        <span>{{ $status }}</span>
        <strong>{{ $count }}</strong>
      </div>
    @endforeach
  </div>

  {{-- PLUGIN Chart.js: grafik batang jumlah reservasi per status --}}
  <section class="card">
    <h2>Grafik reservasi per status</h2>
    <div class="chart-box">
      <canvas id="chart" data-summary='@json($summary)'></canvas>
    </div>
  </section>

  {{-- Tabel semua reservasi (admin dapat mengubah status langsung) --}}
  <section class="card" style="padding: 0; overflow: hidden;">
    <div style="padding: 16px 20px; border-bottom: 1px solid var(--border);">
      <h2 style="margin: 0;">Semua reservasi ({{ $bookings->count() }})</h2>
    </div>

    @if($bookings->isNotEmpty())
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kode</th>
              <th>Pelanggan</th>
              <th>Layanan</th>
              <th>Jadwal</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($bookings as $booking)
              <tr>
                <td>SLN-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>
                  <strong>{{ $booking->customer_name ?? $booking->user->name }}</strong>
                  <br><span class="text-muted" style="font-size: 0.84rem;">{{ $booking->phone ?? '-' }}</span>
                </td>
                <td>{{ $booking->service->name }}</td>
                <td>{{ $booking->date->format('d-m-Y') }} &bull; {{ $booking->time }}</td>
                <td>Rp{{ number_format($booking->total, 0, ',', '.') }}</td>
                <td>
                  {{-- UPDATE status otomatis saat pilihan berubah --}}
                  <form method="post" action="{{ route('admin.status', $booking) }}" style="margin: 0;">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-control" aria-label="Status reservasi" onchange="this.form.submit()">
                      @foreach(\App\Models\Booking::STATUSES as $status)
                        <option value="{{ $status }}" @selected($booking->status === $status)>{{ $status }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div style="padding: 20px;">
        <p class="text-muted" style="margin: 0;">Belum ada reservasi.</p>
      </div>
    @endif
  </section>

  {{-- Log aktivitas dari file storage/app/private/booking_log.txt --}}
  <section class="card">
    <h2>Aktivitas terakhir</h2>
    @if(count($logs))
      <ul class="log-list">
        @foreach(array_reverse($logs) as $log)
          <li>{{ $log }}</li>
        @endforeach
      </ul>
    @else
      <p class="text-muted" style="margin: 0;">Belum ada catatan aktivitas.</p>
    @endif
  </section>
@endsection
