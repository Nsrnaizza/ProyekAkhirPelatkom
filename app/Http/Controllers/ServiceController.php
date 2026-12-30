<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

/**
 * ServiceController
 * Mengatur tampilan layanan publik (beranda & katalog)
 * serta fitur CRUD (Create, Read, Update, Delete) layanan pada panel admin.
 */
class ServiceController extends Controller
{
    /**
     * READ (Publik - Beranda): Menampilkan maksimal 3 layanan aktif di halaman home.
     */
    public function home()
    {
        $services = Service::where('is_active', true)->take(3)->get();

        return view('home', compact('services'));
    }

    /**
     * READ (Publik - Katalog): Menampilkan seluruh layanan aktif pada halaman /layanan.
     */
    public function catalog()
    {
        $services = Service::where('is_active', true)->get();

        return view('services', compact('services'));
    }

    /**
     * READ (Admin): Menampilkan daftar semua layanan (aktif maupun nonaktif).
     */
    public function index()
    {
        $services = Service::latest()->get();

        return view('admin.services', compact('services'));
    }

    /**
     * CREATE (Admin - Form): Menampilkan form kosong untuk menambah layanan baru.
     */
    public function create()
    {
        $service = new Service(['is_active' => true]);

        return view('admin.form', compact('service'));
    }

    /**
     * UPDATE (Admin - Form): Menampilkan form ubah data untuk layanan yang dipilih.
     */
    public function edit(Service $service)
    {
        return view('admin.form', compact('service'));
    }

    /**
     * CREATE (Admin - Simpan): Memvalidasi dan menyimpan layanan baru ke database.
     */
    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return redirect()->route('services.index')->with('success', 'Layanan ditambahkan.');
    }

    /**
     * UPDATE (Admin - Simpan): Memperbarui data layanan yang sudah ada di database.
     */
    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

        return redirect()->route('services.index')->with('success', 'Layanan diperbarui.');
    }

    /**
     * DELETE (Admin): Menghapus layanan dari database jika belum pernah dipesan.
     */
    public function destroy(Service $service)
    {
        // Layanan yang sudah memiliki riwayat reservasi tidak boleh dihapus
        if ($service->bookings()->exists()) {
            return back()->with('error', 'Layanan sudah pernah dipesan. Nonaktifkan saja.');
        }

        $service->delete();

        return back()->with('success', 'Layanan dihapus.');
    }

    /**
     * Aturan validasi bersama yang dipakai oleh method store() dan update().
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|max:100',
            'description' => 'required|max:500',
            'price' => 'required|integer|min:0|max:100000000',
            'duration' => 'required|integer|min:5|max:600',
            'is_active' => 'required|boolean',
        ]);
    }
}
