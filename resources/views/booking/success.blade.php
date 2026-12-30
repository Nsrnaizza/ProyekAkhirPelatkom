{{--
  Halaman Reservasi Berhasil / Tiket
  Route  : GET /reservasi/{booking}/berhasil (name: booking.success) -> BookingController@success
  Plugin :
    - Bootstrap Icons (ikon tahapan, centang, & tombol)
    - DomPDF (melalui tombol Unduh Tiket PDF -> route booking.pdf)
    - SweetAlert2 (konfirmasi pembatalan reservasi)
--}}
@extends('layout')
@section('title', 'Reservasi Berhasil — Salon Melati')

@section('content')
  <div class="confirm-wrap">
    {{-- Penanda tahapan selesai --}}
    <div class="steps-mini" aria-label="Tahapan pemesanan">
      <span class="is-done"><i class="bi bi-check-circle-fill"></i> 1. Pilih Jadwal</span>
      <i class="bi bi-chevron-right"></i>
      <span class="is-done"><i class="bi bi-check-circle-fill"></i> 2. Konfirmasi</span>
      <i class="bi bi-chevron-right"></i>
      <span class="is-done"><i class="bi bi-check-circle-fill"></i> 3. Tiket</span>
    </div>

    {{-- Kartu tiket digital resmi Salon Melati --}}
    <div class="ticket-box">
      {{-- Bagian atas tiket: nama salon & kode tiket SLN-XXXX --}}
      <div class="ticket-top">
        <div>
          <strong><i class="bi bi-flower1"></i> Salon Melati</strong>
          <small>Bukti Reservasi Perawatan</small>
        </div>
        <span class="ticket-code-pill">SLN-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
      </div>

      <div class="ticket-body">
        <div class="ticket-notice">
          <i class="bi bi-check-circle-fill"></i>
          <div><strong>Reservasi berhasil!</strong> Simpan tiket ini dan tunjukkan saat tiba di salon.</div>
        </div>

        {{-- Grid rincian data reservasi pelanggan --}}
        <div class="ticket-meta">
          <div class="ticket-meta-item">
            <small>Nama pemesan</small>
            <strong>{{ $booking->customer_name ?? $booking->user->name }}</strong>
          </div>
          <div class="ticket-meta-item">
            <small>No. HP / WhatsApp</small>
            <strong>{{ $booking->phone ?? '-' }}</strong>
          </div>
          <div class="ticket-meta-item">
            <small>Layanan</small>
            <strong>{{ $booking->service->name }}</strong>
          </div>
          <div class="ticket-meta-item">
            <small>Jadwal kunjungan</small>
            <strong>{{ $booking->date->format('d-m-Y') }} &bull; {{ $booking->time }} WIB</strong>
          </div>
          <div class="ticket-meta-item">
            <small>Status reservasi</small>
            <span class="badge badge-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
          </div>
          <div class="ticket-meta-item">
            <small>Pembayaran</small>
            <strong>Bayar di salon</strong>
          </div>
        </div>

        <div class="summary-total" style="border-top: 0; margin-top: 8px; padding-top: 10px;">
          <span>Total tagihan</span>
          <strong>Rp{{ number_format($booking->total, 0, ',', '.') }}</strong>
        </div>

        <div class="actions" style="margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--border); justify-content: space-between;">
          <div class="actions">
            {{-- PLUGIN DomPDF: unduh tiket reservasi PDF --}}
            <a class="btn" href="{{ route('booking.pdf', $booking) }}">
              <i class="bi bi-file-earmark-pdf"></i> Unduh Tiket PDF
            </a>
            <a class="btn btn-outline" href="{{ route('booking.index') }}">Reservasi Saya</a>
          </div>

          {{-- Tombol batal hanya muncul jika status masih menunggu atau dikonfirmasi --}}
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
