{{--
  Halaman Katalog Layanan (Publik)
  Route  : GET /layanan (name: catalog) -> ServiceController@catalog
  Plugin : Bootstrap Icons (ikon pencarian, durasi, & tombol)
  Fitur  : Pencarian layanan dan pengurutan (harga / durasi) di sisi klien
  Gambar : Otomatis memilih foto di public/images/services/ sesuai nama layanan,
           dengan gambar cadangan public/images/salon-melati.jpg untuk layanan baru.
--}}
@extends('layout')
@section('title', 'Daftar Layanan — Salon Melati')

@section('content')
  {{-- Header halaman katalog layanan --}}
  <div class="page-head">
    <div>
      <h1>Daftar layanan</h1>
      <p>Pilih perawatan sesuai kebutuhan Anda &bull; Jam sesi 09:00 – 17:00 WIB &bull; Bayar di salon.</p>
    </div>
    <a class="btn" href="{{ route('booking.create') }}">
      <i class="bi bi-calendar-plus"></i> Pesan Jadwal
    </a>
  </div>

  {{-- Toolbar pencarian & urutkan layanan --}}
  @if($services->isNotEmpty())
    <div class="catalog-bar">
      <div class="catalog-search">
        <i class="bi bi-search"></i>
        <input class="form-control" type="search" id="serviceSearch" placeholder="Cari layanan atau deskripsi..." aria-label="Cari layanan">
      </div>

      <div class="catalog-sort">
        <span class="text-muted" id="serviceCount" style="font-size: 0.86rem; white-space: nowrap;">
          {{ $services->count() }} layanan
        </span>
        <select class="form-control" id="serviceSort" aria-label="Urutkan layanan">
          <option value="default">Urutan: Default</option>
          <option value="price-asc">Harga: Termurah</option>
          <option value="price-desc">Harga: Termahal</option>
          <option value="duration-asc">Durasi: Tercepat</option>
        </select>
      </div>
    </div>
  @endif

  {{-- Daftar kartu layanan --}}
  <div class="grid-3" id="serviceGrid">
    @forelse($services as $index => $service)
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

        {{-- Kartu layanan: menyimpan data-price & data-duration untuk fitur urutkan --}}
        <article
        class="service-card"
        data-index="{{ $index }}"
        data-price="{{ $service->price }}"
        data-duration="{{ $service->duration }}"
        data-search="{{ strtolower($service->name . ' ' . $service->description) }}"
      >
        <div>
          <div class="service-thumb">
            <img class="service-img" src="{{ asset($img) }}" alt="{{ $service->name }}">
          </div>
          <h3>{{ $service->name }}</h3>
          <p>{{ $service->description }}</p>
        </div>

        <div>
          {{-- Harga, durasi, dan tombol pesan yang otomatis memilih layanan di form --}}
          <div class="service-meta" style="margin-bottom: 10px;">
            <span class="price">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
            <span class="badge"><i class="bi bi-clock"></i> {{ $service->duration }} menit</span>
          </div>
          <a class="btn btn-dark btn-sm btn-block" href="{{ route('booking.create', ['service_id' => $service->id]) }}">
            <i class="bi bi-calendar-check"></i> Pesan Layanan
          </a>
        </div>
      </article>
    @empty
      <div class="card" style="grid-column: 1 / -1;">
        <p class="text-muted" style="margin: 0;">Belum ada layanan yang tersedia.</p>
      </div>
    @endforelse
  </div>

  {{-- Pesan jika hasil pencarian kosong --}}
  <div class="card" id="searchEmpty" style="display: none;">
    <p class="text-muted" style="margin: 0;">
      <i class="bi bi-search"></i> Layanan tidak ditemukan. Coba gunakan kata kunci lain.
    </p>
  </div>

  {{-- Info tambahan di bagian bawah --}}
  @if($services->isNotEmpty())
    <div class="card catalog-note">
      <div>
        <strong>Butuh permintaan khusus?</strong>
        <span class="text-muted">Anda dapat menambahkan catatan atau preferensi saat mengisi formulir reservasi.</span>
      </div>
      <a class="btn btn-outline btn-sm" href="{{ route('booking.create') }}">Buat Reservasi</a>
    </div>
  @endif
@endsection

@push('scripts')
<script>
  // Filter pencarian & urutkan kartu layanan di halaman katalog
  (function () {
    const grid = document.getElementById('serviceGrid');
    const search = document.getElementById('serviceSearch');
    const sort = document.getElementById('serviceSort');
    const count = document.getElementById('serviceCount');
    const empty = document.getElementById('searchEmpty');
    if (!grid || !search || !sort) return;

    const cards = Array.from(grid.querySelectorAll('.service-card'));

    function updateCatalog() {
      const q = search.value.trim().toLowerCase();
      const mode = sort.value;

      const sorted = [...cards].sort((a, b) => {
        if (mode === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
        if (mode === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
        if (mode === 'duration-asc') return Number(a.dataset.duration) - Number(b.dataset.duration);
        return Number(a.dataset.index) - Number(b.dataset.index);
      });

      let visible = 0;
      sorted.forEach(card => {
        const match = !q || card.dataset.search.includes(q);
        card.style.display = match ? '' : 'none';
        if (match) visible++;
        grid.appendChild(card);
      });

      if (count) count.textContent = visible + ' layanan';
      if (empty) empty.style.display = visible === 0 ? 'block' : 'none';
    }

    search.addEventListener('input', updateCatalog);
    sort.addEventListener('change', updateCatalog);
  })();
</script>
@endpush
