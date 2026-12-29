# Dokumentasi Aplikasi & Penempatan Plugin — Salon Melati

Aplikasi reservasi salon sederhana berbasis **Laravel 12** dengan fitur autentikasi (pelanggan & admin), **CRUD layanan**, **alur pemesanan jadwal**, **cetak bukti PDF**, dan **dashboard admin**.

---

## 1. Daftar Plugin & Lokasi Penempatannya

| No | Plugin | Cara Muat | Lokasi Inisialisasi / Kode | Halaman Pemakai | Fungsi |
|----|--------|-----------|----------------------------|-----------------|--------|
| 1 | **Bootstrap Icons** (`1.11.3`) | CDN CSS | `resources/views/layout.blade.php` (`<head>`) | Semua halaman | Menampilkan ikon sederhana pada navbar, tombol, dan durasi layanan. |
| 2 | **AOS** (`2.3.4`) | CDN CSS & JS | `resources/views/layout.blade.php` (`AOS.init({ once: true })`) | `resources/views/home.blade.php` (`data-aos="fade-up"`) | Animasi muncul ringan saat halaman beranda dibuka. |
| 3 | **Flatpickr** (`4.6.13`) | CDN CSS & JS | `resources/views/layout.blade.php` (`flatpickr(dateInput, ...)`) | `resources/views/booking/create.blade.php` (`input[name="date"]`) | Kalender pemilih tanggal (minimal besok / `H+1`). |
| 4 | **Tom Select** (`2.3.1`) | CDN CSS & JS | `resources/views/layout.blade.php` (`new TomSelect(serviceSelect)`) | `resources/views/booking/create.blade.php` (`select[name="service_id"]`) | Dropdown pilihan layanan yang bisa dicari (searchable). |
| 5 | **IMask** (`7.6.1`) | CDN JS | `resources/views/layout.blade.php` (`IMask(phoneInput, ...)`) | `resources/views/booking/create.blade.php` (`input[type="tel"]`) | Membatasi input No. HP agar hanya menerima angka dan tanda `+` di depan. |
| 6 | **Chart.js** (`4.4.1`) | CDN JS | `resources/views/layout.blade.php` (`new Chart(chartEl, ...)`) | `resources/views/admin/dashboard.blade.php` (`<canvas id="chart">`) | Menampilkan grafik batang jumlah reservasi per status. |
| 7 | **SweetAlert2** (`v11`) | CDN JS | `resources/views/layout.blade.php`, `resources/views/admin/services.blade.php`, `booking/index.blade.php`, `booking/success.blade.php` (`@push('scripts')`) | Semua halaman (flash `success`/`error`), `admin/services.blade.php` (hapus layanan), `booking/index.blade.php` & `booking/success.blade.php` (batal reservasi) | Pop-up notifikasi sukses/gagal serta konfirmasi hapus layanan & pembatalan reservasi. |
| 8 | **DomPDF** (`barryvdh/laravel-dompdf`) | Composer PHP | `app/Http/Controllers/BookingController.php` (`pdf()`) + route `booking.pdf` | `resources/views/booking/pdf.blade.php` (diakses dari `booking/index.blade.php` & `booking/success.blade.php`) | Membuat dan mengunduh bukti reservasi dalam format PDF. |

> **Catatan:** Plugin nomor 1–7 dimuat lewat CDN sehingga memerlukan koneksi internet saat dibuka di browser. Plugin nomor 8 (**DomPDF**) berjalan di sisi server melalui Composer.

---

## 2. Alur CRUD Utama

### A. CRUD Layanan (Admin)
Dikelola oleh `app/Http/Controllers/ServiceController.php` dan dilindungi middleware `auth` + `AdminOnly`:
- **Read:** `GET /admin/services` (`admin/services.blade.php`) — daftar semua layanan
- **Create:** `GET /admin/services/create` (`admin/form.blade.php`) → `POST /admin/services` (`store`)
- **Update:** `GET /admin/services/{service}/edit` (`admin/form.blade.php`) → `PUT /admin/services/{service}` (`update`)
- **Delete:** `DELETE /admin/services/{service}` (`destroy`) — layanan yang sudah pernah dipesan tidak dapat dihapus (disarankan dinonaktifkan).

### B. Reservasi (Pelanggan & Admin)
Dikelola oleh `app/Http/Controllers/BookingController.php`:
- **Read (Pelanggan):** `GET /reservasi` (`booking/index.blade.php`)
- **Create (Pelanggan):** `GET /reservasi/baru` (`booking/create.blade.php`) → `POST /reservasi/konfirmasi` (`booking/confirm.blade.php`) → `POST /reservasi` (`store`) → `GET /reservasi/{booking}/berhasil` (`booking/success.blade.php`)
- **Cancel (Pelanggan):** `PATCH /reservasi/{booking}/batal` (`cancel`) — hanya untuk reservasi milik sendiri dengan status `menunggu` atau `dikonfirmasi`
- **Export PDF:** `GET /reservasi/{booking}/pdf` (`booking/pdf.blade.php`)
- **Read (Admin):** `GET /admin` (`admin/dashboard.blade.php`)
- **Update Status (Admin):** `PATCH /admin/reservasi/{booking}` (`updateStatus`)

### C. Autentikasi
Dikelola oleh `app/Http/Controllers/AuthController.php`:
- `GET /login` & `GET /admin/login` (`auth/login.blade.php`) → `POST /login`
- `GET /daftar` (`auth/register.blade.php`) → `POST /daftar`
- `POST /logout`

---

## 3. Cara Menjalankan & Database

1. Jalankan migration (termasuk kolom tambahan `customer_name`, `phone`, `note` pada tabel `bookings`):
   ```bash
   php artisan migrate
   ```
2. (Opsional, bila database masih kosong) isi data contoh dari `database/seeders/DatabaseSeeder.php`:
   ```bash
   php artisan db:seed
   ```
   - Admin: `admin@salon.test` / password: `password`
   - Pelanggan: `user@salon.test` / password: `password`
3. Jalankan server lokal atau akses melalui Laragon:
   ```bash
   php artisan serve
   ```
