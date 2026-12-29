{{--
  Halaman Kelola Layanan Admin (READ & DELETE layanan)
  Route  : GET /admin/services (name: services.index) -> ServiceController@index
  Hapus  : DELETE /admin/services/{service} (name: services.destroy) -> ServiceController@destroy
  Plugin yang aktif di halaman ini:
    - SweetAlert2     : dialog konfirmasi sebelum hapus & notifikasi hasil hapus
    - Bootstrap Icons : ikon tombol
--}}
@extends('layout')
@section('title', 'Kelola Layanan — Salon Melati')

@section('content')
  <div class="page-head">
    <div>
      <h1>Kelola layanan</h1>
      <p>Tambah, ubah, atau hapus layanan yang tampil di halaman pelanggan.</p>
    </div>
    <div class="actions">
      <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
      <a class="btn" href="{{ route('services.create') }}">
        <i class="bi bi-plus-lg"></i> Tambah Layanan
      </a>
    </div>
  </div>

  <section class="card" style="padding: 0; overflow: hidden;">
    @if($services->isNotEmpty())
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Nama Layanan</th>
              <th>Durasi</th>
              <th>Harga</th>
              <th>Status</th>
              <th class="text-right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($services as $service)
              <tr>
                <td>
                  <strong>{{ $service->name }}</strong>
                  <br><span class="text-muted" style="font-size: 0.84rem;">{{ \Illuminate\Support\Str::limit($service->description, 60) }}</span>
                </td>
                <td>{{ $service->duration }} mnt</td>
                <td>Rp{{ number_format($service->price, 0, ',', '.') }}</td>
                <td>
                  @if($service->is_active)
                    <span class="badge badge-dikonfirmasi">Aktif</span>
                  @else
                    <span class="badge badge-nonaktif">Nonaktif</span>
                  @endif
                </td>
                <td class="text-right">
                  <div class="actions" style="justify-content: flex-end;">
                    <a class="btn btn-outline btn-sm" href="{{ route('services.edit', $service) }}">Ubah</a>
                    <form method="post" action="{{ route('services.destroy', $service) }}" class="js-delete-service" style="margin: 0;">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div style="padding: 20px;">
        <p class="text-muted" style="margin: 0;">Belum ada layanan. Klik "Tambah Layanan" untuk membuat data baru.</p>
      </div>
    @endif
  </section>
@endsection

@push('scripts')
<script>
  // PLUGIN SweetAlert2: dialog konfirmasi hapus layanan (fallback confirm() bila offline)
  document.querySelectorAll('.js-delete-service').forEach(form => {
    form.addEventListener('submit', e => {
      if (!window.Swal) {
        if (!confirm('Hapus layanan ini?')) e.preventDefault();
        return;
      }
      e.preventDefault();
      Swal.fire({
        title: 'Hapus layanan?',
        text: 'Layanan yang sudah pernah dipesan tidak dapat dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then(result => {
        if (result.isConfirmed) form.submit();
      });
    });
  });
</script>
@endpush
