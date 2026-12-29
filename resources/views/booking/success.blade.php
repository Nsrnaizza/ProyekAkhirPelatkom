{{--
  Halaman Reservasi Berhasil / Tiket
  Route  : GET /reservasi/{booking}/berhasil (name: booking.success) -> BookingController@success
  Plugin :
    - Bootstrap Icons (ikon tombol)
    - DomPDF (melalui tombol Unduh Tiket PDF -> route booking.pdf)
    - SweetAlert2 (konfirmasi pembatalan reservasi)
--}}
@extends('layout')
@section('title', 'Reservasi Berhasil — Salon Melati')

@section('content')
  <div class="card card-narrow">
    <h1>Reservasi berhasil</h1>
    <p class="subtitle">Simpan tiket ini dan tunjukkan saat datang. Pembayaran dilakukan di salon.</p>

    @php
      $rows = [
        'Kode tiket'    => 'SLN-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT),
        'Nama'          => $booking->customer_name ?? $booking->user->name,
        'No. HP'        => $booking->phone ?? '-',
        'Layanan'       => $booking->service->name,
        'Jadwal'        => $booking->date->format('d-m-Y') . ' ' . $booking->time,
        'Status'        => ucfirst($booking->status),
        'Total tagihan' => 'Rp' . number_format($booking->total, 0, ',', '.'),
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

    <div class="actions">
      {{-- PLUGIN DomPDF: unduh tiket reservasi PDF --}}
      <a class="btn" href="{{ route('booking.pdf', $booking) }}">
        <i class="bi bi-file-earmark-pdf"></i> Unduh Tiket PDF
      </a>
      <a class="btn btn-outline" href="{{ route('booking.index') }}">Reservasi Saya</a>

      @if(in_array($booking->status, ['menunggu', 'dikonfirmasi'], true))
        <form method="post" action="{{ route('booking.cancel', $booking) }}" class="js-cancel-booking" style="margin: 0;">
          @csrf
          @method('PATCH')
          <button class="btn btn-danger" type="submit">
            <i class="bi bi-x-circle"></i> Batalkan
          </button>
        </form>
      @endif
    </div>
  </div>
@endsection

@push('scripts')
<script>
  // PLUGIN SweetAlert2: konfirmasi sebelum membatalkan reservasi (fallback confirm() bila offline)
  document.querySelectorAll('.js-cancel-booking').forEach(form => {
    form.addEventListener('submit', e => {
      if (!window.Swal) {
        if (!confirm('Yakin ingin membatalkan reservasi ini?')) e.preventDefault();
        return;
      }
      e.preventDefault();
      Swal.fire({
        title: 'Batalkan reservasi?',
        text: 'Jadwal yang dibatalkan akan kembali tersedia untuk pelanggan lain.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, batalkan',
        cancelButtonText: 'Kembali'
      }).then(result => {
        if (result.isConfirmed) form.submit();
      });
    });
  });
</script>
@endpush
