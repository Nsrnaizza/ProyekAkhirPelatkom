{{--
  Halaman Form Tambah & Ubah Layanan Admin (CREATE & UPDATE layanan)
  Tambah : GET /admin/services/create -> POST /admin/services (ServiceController@store)
  Ubah   : GET /admin/services/{service}/edit -> PUT /admin/services/{service} (ServiceController@update)
  Plugin : Bootstrap Icons
--}}
@extends('layout')
@section('title', ($service->exists ? 'Ubah' : 'Tambah') . ' Layanan — Salon Melati')

@section('content')
  <div class="card card-narrow">
    <h1>{{ $service->exists ? 'Ubah' : 'Tambah' }} layanan</h1>
    <p class="subtitle">Lengkapi detail layanan di bawah ini lalu klik Simpan.</p>

    {{-- Form tambah/ubah layanan: action & method @method('PUT') otomatis menyesuaikan mode --}}
    <form method="post" action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}">
      @csrf
      @if($service->exists) @method('PUT') @endif

      {{-- Pilihan status aktif/nonaktif untuk mengontrol tampil di halaman pelanggan --}}
      <div class="form-group">
        <label for="name">Nama layanan</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $service->name) }}" required autofocus>
      </div>

      {{-- Pilihan status aktif/nonaktif untuk mengontrol tampil di halaman pelanggan --}}
      <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" required>{{ old('description', $service->description) }}</textarea>
      </div>

      {{-- Input harga & durasi layanan dalam satuan rupiah dan menit --}}
      <div class="form-row">
        {{-- Pilihan status aktif/nonaktif untuk mengontrol tampil di halaman pelanggan --}}
      <div class="form-group">
          <label for="price">Harga (Rp)</label>
          <input class="form-control" id="price" type="number" name="price" min="0" value="{{ old('price', $service->price) }}" required>
        </div>

        {{-- Pilihan status aktif/nonaktif untuk mengontrol tampil di halaman pelanggan --}}
      <div class="form-group">
          <label for="duration">Durasi (menit)</label>
          <input class="form-control" id="duration" type="number" name="duration" min="5" max="600" value="{{ old('duration', $service->duration) }}" required>
        </div>
      </div>

      {{-- Pilihan status aktif/nonaktif untuk mengontrol tampil di halaman pelanggan --}}
      <div class="form-group">
        <label for="is_active">Status</label>
        <select class="form-control" id="is_active" name="is_active">
          <option value="1" @selected(old('is_active', $service->is_active))>Aktif</option>
          <option value="0" @selected(! old('is_active', $service->is_active))>Nonaktif</option>
        </select>
      </div>

      <div class="actions">
        <button class="btn" type="submit"><i class="bi bi-check-lg"></i> Simpan</button>
        <a class="btn btn-outline" href="{{ route('services.index') }}">Kembali</a>
      </div>
    </form>
  </div>
@endsection
