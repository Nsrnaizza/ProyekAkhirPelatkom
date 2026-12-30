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
  @php
    $selectedServiceId = old('service_id', request('service_id'));
    $selectedSlot = old('time', \App\Models\Booking::SLOTS[0]);
  @endphp

  <div class="page-head">
    <div>
      <h1>Pesan jadwal</h1>
      <p>Pilih layanan dan tentukan tanggal serta jam sesi kunjungan Anda.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('catalog') }}">
      <i class="bi bi-scissors"></i> Lihat Layanan
    </a>
  </div>

  <div class="booking-grid">
    {{-- Kolom Kiri: Formulir Pemesanan --}}
    <div class="card">
      <form method="post" action="{{ route('booking.confirm') }}">
        @csrf

        <div class="form-section-title">1. Layanan &amp; Jadwal</div>

        {{-- PLUGIN Tom Select: dropdown layanan yang bisa dicari --}}
        <div class="form-group">
          <label for="service_id">Layanan perawatan</label>
          <select class="form-control" id="service_id" name="service_id" required>
            @foreach($services as $service)
              <option
                value="{{ $service->id }}"
                data-name="{{ $service->name }}"
                data-price="{{ $service->price }}"
                data-duration="{{ $service->duration }}"
                @selected($selectedServiceId == $service->id)
              >
                {{ $service->name }} — Rp{{ number_format($service->price, 0, ',', '.') }} ({{ $service->duration }} mnt)
              </option>
            @endforeach
          </select>
        </div>

        {{-- PLUGIN Flatpickr: pemilih tanggal kalender (minimal besok) --}}
        <div class="form-group">
          <label for="date">Tanggal kunjungan</label>
          <input class="form-control" id="date" type="date" name="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('date') }}" placeholder="Pilih tanggal..." required>
          <span class="hint">Pemesanan dibuka mulai besok ({{ now()->addDay()->format('d-m-Y') }}).</span>
        </div>

        {{-- Pilihan jam sesi (sinkron dengan input hidden name="time") --}}
        <div class="form-group">
          <label>Jam sesi</label>
          <input type="hidden" name="time" id="timeInput" value="{{ $selectedSlot }}">
          <div class="slot-grid" id="slotGrid" role="group" aria-label="Pilihan jam sesi">
            @foreach(\App\Models\Booking::SLOTS as $slot)
              <button type="button" class="slot-btn {{ $selectedSlot === $slot ? 'is-selected' : '' }}" data-slot="{{ $slot }}">
                {{ $slot }}
              </button>
            @endforeach
          </div>
        </div>

        <div class="form-section-title form-section-gap">2. Data Pemesan</div>

        <div class="form-row">
          <div class="form-group">
            <label for="customer_name">Nama pemesan</label>
            <input class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required>
          </div>

          {{-- PLUGIN IMask: hanya menerima angka dan tanda + di depan --}}
          <div class="form-group">
            <label for="phone">No. HP / WhatsApp</label>
            <input class="form-control" id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="081234567890" required>
          </div>
        </div>

        <div class="form-group">
          <label for="note">
            Catatan (opsional)
            <span class="text-muted" style="font-weight: 400; float: right;"><span id="noteCount">{{ strlen(old('note', '')) }}</span>/200</span>
          </label>
          <textarea class="form-control" id="note" name="note" maxlength="200" placeholder="Misalnya permintaan khusus atau preferensi terapis">{{ old('note') }}</textarea>
        </div>

        <div class="actions" style="margin-top: 18px;">
          <button class="btn" type="submit">
            Lanjut ke Konfirmasi <i class="bi bi-arrow-right"></i>
          </button>
          <a class="btn btn-outline" href="{{ route('booking.index') }}">Riwayat Saya</a>
        </div>
      </form>
    </div>

    {{-- Kolom Kanan: Ringkasan Pesanan --}}
    <aside class="card summary-box">
      <h2 style="margin-bottom: 12px;">Ringkasan pesanan</h2>

      <ul class="detail-list">
        <li>
          <span>Layanan</span>
          <strong id="sumService">-</strong>
        </li>
        <li>
          <span>Durasi</span>
          <strong id="sumDuration">-</strong>
        </li>
        <li>
          <span>Tanggal</span>
          <strong id="sumDate">Belum dipilih</strong>
        </li>
        <li>
          <span>Jam sesi</span>
          <strong id="sumTime">{{ $selectedSlot }} WIB</strong>
        </li>
      </ul>

      <div class="summary-total">
        <span>Total biaya</span>
        <strong id="sumPrice">Rp0</strong>
      </div>

      <div class="alert alert-info" style="margin: 16px 0 0;">
        <i class="bi bi-info-circle"></i>
        Pembayaran dilakukan langsung di salon. Tiket PDF tersedia setelah konfirmasi.
      </div>
    </aside>
  </div>
@endsection

@push('scripts')
<script>
  // Sinkronisasi pilihan slot jam & pembaruan ringkasan pesanan secara langsung
  (function () {
    const serviceEl = document.getElementById('service_id');
    const dateEl = document.getElementById('date');
    const timeInput = document.getElementById('timeInput');
    const slotBtns = document.querySelectorAll('#slotGrid .slot-btn');
    const noteEl = document.getElementById('note');
    const noteCount = document.getElementById('noteCount');

    const sumService = document.getElementById('sumService');
    const sumDuration = document.getElementById('sumDuration');
    const sumDate = document.getElementById('sumDate');
    const sumTime = document.getElementById('sumTime');
    const sumPrice = document.getElementById('sumPrice');

    function formatRupiah(num) {
      return 'Rp' + Number(num || 0).toLocaleString('id-ID');
    }

    function formatDateID(val) {
      if (!val || !val.includes('-')) return 'Belum dipilih';
      const [y, m, d] = val.split('-');
      return `${d}-${m}-${y}`;
    }

    function updateSummary() {
      if (serviceEl && serviceEl.selectedOptions.length) {
        const opt = serviceEl.selectedOptions[0];
        sumService.textContent = opt.dataset.name || opt.textContent.trim();
        sumDuration.textContent = (opt.dataset.duration || '-') + ' menit';
        sumPrice.textContent = formatRupiah(opt.dataset.price);
      }
      if (dateEl) sumDate.textContent = formatDateID(dateEl.value);
      if (timeInput) sumTime.textContent = timeInput.value + ' WIB';
    }

    slotBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        if (timeInput) timeInput.value = btn.dataset.slot;
        slotBtns.forEach(b => b.classList.toggle('is-selected', b === btn));
        updateSummary();
      });
    });

    if (serviceEl) serviceEl.addEventListener('change', updateSummary);
    if (dateEl) dateEl.addEventListener('change', updateSummary);
    if (noteEl && noteCount) {
      noteEl.addEventListener('input', () => { noteCount.textContent = noteEl.value.length; });
    }

    updateSummary();
  })();
</script>
@endpush
