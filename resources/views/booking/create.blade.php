{{--
  Halaman Form Pemesanan Jadwal (CREATE tahap 1)
  Route  : GET /reservasi/baru (name: booking.create) -> BookingController@create
  Submit : POST /reservasi/konfirmasi (name: booking.confirm) -> BookingController@confirm
  Plugin yang aktif di halaman ini (diinisialisasi di layout.blade.php):
    - Tom Select : dropdown select[name="service_id"] agar layanan bisa dicari
    - Flatpickr  : input[name="date"] menampilkan kalender pemilih tanggal
    - IMask      : input[type="tel"] membatasi No. HP hanya angka & tanda +
    - SweetAlert2: menampilkan pesan jika jadwal bentrok (session error)
--}}
@extends('layout')
@section('title', 'Pesan Jadwal — Salon Melati')

@section('content')
  <div class="card card-narrow" style="max-width: 620px;">
    <h1>Pesan jadwal</h1>
    <p class="subtitle">Isi formulir di bawah ini, lalu periksa kembali data pada halaman konfirmasi.</p>

    <form method="post" action="{{ route('booking.confirm') }}">
      @csrf

      {{-- PLUGIN Tom Select: dropdown layanan yang bisa dicari --}}
      <div class="form-group">
        <label for="service_id">Layanan</label>
        <select class="form-control" id="service_id" name="service_id" required>
          @foreach($services as $service)
            <option value="{{ $service->id }}" @selected(old('service_id', request('service_id')) == $service->id)>
              {{ $service->name }} — Rp{{ number_format($service->price, 0, ',', '.') }} ({{ $service->duration }} mnt)
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-row">
        {{-- PLUGIN Flatpickr: pemilih tanggal kalender (minimal besok) --}}
        <div class="form-group">
          <label for="date">Tanggal</label>
          <input class="form-control" id="date" type="date" name="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('date') }}" placeholder="Pilih tanggal" required>
        </div>

        <div class="form-group">
          <label for="time">Jam sesi</label>
          <select class="form-control" id="time" name="time" required>
            @foreach(\App\Models\Booking::SLOTS as $slot)
              <option value="{{ $slot }}" @selected(old('time') === $slot)>{{ $slot }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="customer_name">Nama pemesan</label>
          <input class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required>
        </div>

        {{-- PLUGIN IMask: hanya menerima angka dan tanda + di depan --}}
        <div class="form-group">
          <label for="phone">No. HP</label>
          <input class="form-control" id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="081234567890" required>
        </div>
      </div>

      <div class="form-group">
        <label for="note">Catatan (opsional)</label>
        <textarea class="form-control" id="note" name="note" maxlength="200" placeholder="Maksimal 200 karakter">{{ old('note') }}</textarea>
      </div>

      <div class="actions">
        <button class="btn" type="submit">Lanjut ke Konfirmasi</button>
        <a class="btn btn-outline" href="{{ route('catalog') }}">Lihat Layanan</a>
      </div>
    </form>
  </div>
@endsection
