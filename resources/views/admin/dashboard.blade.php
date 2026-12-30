{{--
  Halaman Dashboard Admin (READ & UPDATE reservasi)
  Route  : GET /admin (name: admin.dashboard) -> BookingController@dashboard
  Update : PATCH /admin/reservasi/{booking} (name: admin.status) -> BookingController@updateStatus
  Plugin yang aktif di halaman ini:
    - Chart.js        : grafik batang berwarna per status pada <canvas id="chart">
    - SweetAlert2     : notifikasi saat status reservasi berhasil diubah
    - Bootstrap Icons : ikon tombol
--}}
@extends('layout')
@section('title', 'Dashboard Admin — Salon Melati')

@section('content')
  <div class="page-head">
    <div>
      <h1>Dashboard admin</h1>
      <p>Ringkasan reservasi, grafik status, dan pengelolaan jadwal masuk.</p>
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
      <div class="stat-card stat-{{ $status }}">
        <span>{{ $status }}</span>
        <strong>{{ $count }}</strong>
      </div>
    @endforeach
  </div>

  {{-- Baris Grafik (kiri) & Log Aktivitas (kanan) --}}
  <div class="admin-row">
    {{-- PLUGIN Chart.js: grafik batang dengan warna berbeda per status --}}
    <section class="card">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
        <h2 style="margin: 0;">Grafik reservasi per status</h2>
        <span class="badge">{{ $bookings->count() }} total</span>
      </div>
      <div class="chart-box" style="flex: 1;">
        <canvas id="chart" data-summary='@json($summary)'></canvas>
      </div>
    </section>

    {{-- Log aktivitas dari file storage/app/private/booking_log.txt --}}
    <section class="card">
      <h2 style="margin-bottom: 10px;">Aktivitas terakhir</h2>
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
  </div>

  {{-- Rekap Per Layanan & Jadwal Harian (tanpa kartu bertumpuk agar lebih bersih) --}}
  <div class="admin-section-head">
    <div>
      <h2>Rekap layanan &amp; jadwal harian</h2>
      <p>
        Perkiraan pendapatan {{ $selectedDate ? 'tanggal ' . date('d-m-Y', strtotime($selectedDate)) : 'keseluruhan' }} (di luar batal):
        <strong style="color: var(--primary);">Rp{{ number_format($estimatedRevenue ?? 0, 0, ',', '.') }}</strong>
      </p>
    </div>

    {{-- Filter tanggal rekap harian --}}
    <form method="get" action="{{ route('admin.dashboard') }}" class="actions" style="margin: 0;">
      <input class="form-control" type="date" name="tanggal" value="{{ $selectedDate ?? '' }}" style="width: auto;" aria-label="Filter tanggal rekap">
      <button class="btn btn-outline btn-sm" type="submit">
        <i class="bi bi-funnel"></i> Filter
      </button>
      @if(!empty($selectedDate))
        <a class="btn btn-outline btn-sm" href="{{ route('admin.dashboard') }}">Reset</a>
      @endif
    </form>
  </div>

  <div class="recap-grid">
    {{-- Rekap per layanan: diurutkan dari yang paling banyak dipesan --}}
    <section class="card card-table">
      <div class="card-table-head">
        <h3 style="margin: 0;">Rekap per layanan</h3>
        <span class="badge">{{ count($serviceRecap ?? []) }} layanan</span>
      </div>
      @if(!empty($serviceRecap) && count($serviceRecap))
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Layanan</th>
                <th>Pesanan</th>
                <th class="text-right">Perkiraan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($serviceRecap as $idx => $item)
                <tr>
                  <td>
                    <strong>{{ $item['name'] }}</strong>
                    @if($idx === 0)
                      <span class="badge badge-dikonfirmasi" style="margin-left: 4px;">Terlaris</span>
                    @endif
                  </td>
                  <td>{{ $item['count'] }}x</td>
                  <td class="text-right">Rp{{ number_format($item['revenue'], 0, ',', '.') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div style="padding: 18px;">
          <p class="text-muted" style="margin: 0;">Belum ada pesanan aktif pada periode ini.</p>
        </div>
      @endif
    </section>

    {{-- Rekap jadwal per hari: tanggal, daftar jam sesi, & perkiraan pendapatan --}}
    <section class="card card-table">
      <div class="card-table-head">
        <h3 style="margin: 0;">Jadwal &amp; pendapatan per hari</h3>
        <span class="badge">{{ count($dailyRecap ?? []) }} hari</span>
      </div>
      @if(!empty($dailyRecap) && count($dailyRecap))
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Jadwal Sesi</th>
                <th class="text-right">Perkiraan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($dailyRecap as $day)
                <tr>
                  <td style="white-space: nowrap;">
                    <strong>{{ $day['date'] }}</strong>
                    <br><span class="text-muted" style="font-size: 0.82rem;">{{ $day['count'] }} reservasi</span>
                  </td>
                  <td>
                    <div class="schedule-tags">
                      @foreach($day['schedules'] as $slotLabel)
                        <span class="schedule-tag">{{ $slotLabel }}</span>
                      @endforeach
                    </div>
                  </td>
                  <td class="text-right" style="white-space: nowrap;">
                    <strong>Rp{{ number_format($day['revenue'], 0, ',', '.') }}</strong>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div style="padding: 18px;">
          <p class="text-muted" style="margin: 0;">Belum ada jadwal aktif pada periode ini.</p>
        </div>
      @endif
    </section>
  </div>

  {{-- Tabel semua reservasi (admin dapat mengubah status langsung & filter status) --}}
  <section class="card card-table">
    <div class="card-table-head">
      <h2>Semua reservasi ({{ $bookings->count() }})</h2>
      @if($bookings->isNotEmpty())
        <select class="form-control" id="filterStatus" style="width: auto;" aria-label="Filter status reservasi">
          <option value="">Semua status</option>
          @foreach(\App\Models\Booking::STATUSES as $status)
            <option value="{{ $status }}">{{ ucfirst($status) }}</option>
          @endforeach
        </select>
      @endif
    </div>

    @if($bookings->isNotEmpty())
      <div class="table-wrap">
        <table id="bookingTable">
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
              <tr data-status="{{ $booking->status }}">
                <td>SLN-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>
                  <strong>{{ $booking->customer_name ?? $booking->user->name }}</strong>
                  <br><span class="text-muted" style="font-size: 0.84rem;">{{ $booking->phone ?? '-' }}</span>
                </td>
                <td>
                  {{ $booking->service->name }}
                  @if($booking->note)
                    <br><span class="text-muted" style="font-size: 0.82rem;">{{ \Illuminate\Support\Str::limit($booking->note, 45) }}</span>
                  @endif
                </td>
                <td>{{ $booking->date->format('d-m-Y') }} &bull; {{ $booking->time }}</td>
                <td>Rp{{ number_format($booking->total, 0, ',', '.') }}</td>
                <td>
                  {{-- UPDATE status otomatis saat pilihan berubah --}}
                  <form method="post" action="{{ route('admin.status', $booking) }}" style="margin: 0;">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-control status-select is-{{ $booking->status }}" aria-label="Status reservasi" onchange="this.form.submit()">
                      @foreach(\App\Models\Booking::STATUSES as $status)
                        <option value="{{ $status }}" @selected($booking->status === $status)>{{ ucfirst($status) }}</option>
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
@endsection

@push('scripts')
<script>
  // Filter baris tabel berdasarkan status yang dipilih
  const filterStatus = document.getElementById('filterStatus');
  if (filterStatus) {
    filterStatus.addEventListener('change', () => {
      const val = filterStatus.value;
      document.querySelectorAll('#bookingTable tbody tr').forEach(row => {
        row.style.display = (!val || row.dataset.status === val) ? '' : 'none';
      });
    });
  }
</script>
@endpush
