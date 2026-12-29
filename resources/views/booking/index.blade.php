{{--
  Halaman Daftar Reservasi Pelanggan (READ & BATALKAN)
  Route  : GET /reservasi (name: booking.index) -> BookingController@index
  Batal  : PATCH /reservasi/{booking}/batal (name: booking.cancel) -> BookingController@cancel
  Plugin :
    - Bootstrap Icons (ikon tombol)
    - DomPDF (melalui link Unduh PDF -> route booking.pdf)
    - SweetAlert2 (dialog konfirmasi sebelum membatalkan reservasi)
--}}
@extends('layout')
@section('title', 'Reservasi Saya — Salon Melati')

@section('content')
  <div class="page-head">
    <div>
      <h1>Reservasi saya</h1>
      <p>Riwayat pemesanan jadwal Anda beserta tautan unduh bukti PDF dan pembatalan.</p>
    </div>
    <a class="btn" href="{{ route('booking.create') }}">
      <i class="bi bi-calendar-plus"></i> Pesan Baru
    </a>
  </div>

  <div class="card" style="padding: 0; overflow: hidden;">
    @if($bookings->isNotEmpty())
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kode</th>
              <th>Layanan</th>
              <th>Jadwal</th>
              <th>Total</th>
              <th>Status</th>
              <th class="text-right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($bookings as $booking)
              <tr>
                <td>SLN-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>
                  <strong>{{ $booking->service->name }}</strong>
                  @if($booking->customer_name)
                    <br><span class="text-muted" style="font-size: 0.84rem;">{{ $booking->customer_name }}</span>
                  @endif
                </td>
                <td>{{ $booking->date->format('d-m-Y') }} &bull; {{ $booking->time }}</td>
                <td>Rp{{ number_format($booking->total, 0, ',', '.') }}</td>
                <td><span class="badge badge-{{ $booking->status }}">{{ $booking->status }}</span></td>
                <td class="text-right">
                  <div class="actions" style="justify-content: flex-end;">
                    {{-- PLUGIN DomPDF: unduh bukti reservasi dalam format PDF --}}
                    <a class="btn btn-outline btn-sm" href="{{ route('booking.pdf', $booking) }}">
                      <i class="bi bi-file-earmark-pdf"></i> PDF
                    </a>

                    {{-- User hanya boleh membatalkan jika status masih menunggu / dikonfirmasi --}}
                    @if(in_array($booking->status, ['menunggu', 'dikonfirmasi'], true))
                      <form method="post" action="{{ route('booking.cancel', $booking) }}" class="js-cancel-booking" style="margin: 0;">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger btn-sm" type="submit">
                          <i class="bi bi-x-circle"></i> Batal
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div style="padding: 24px;">
        <p class="text-muted" style="margin: 0;">
          Belum ada reservasi. <a href="{{ route('booking.create') }}">Pesan sekarang</a>.
        </p>
      </div>
    @endif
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
