<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf; // PLUGIN DomPDF: untuk cetak bukti reservasi PDF
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * BookingController
 * Menangani alur reservasi pelanggan (daftar, buat, konfirmasi, simpan, cetak PDF)
 * serta dashboard & pembaruan status reservasi untuk admin.
 */
class BookingController extends Controller
{
    /** Nama file log aktivitas reservasi di storage/app/private/ */
    private const LOG_FILE = 'booking_log.txt';

    /**
     * READ (Pelanggan): Menampilkan daftar reservasi milik user yang sedang login.
     */
    public function index(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with('service')
            ->latest()
            ->get();

        return view('booking.index', compact('bookings'));
    }

    /**
     * CREATE (Form): Menampilkan form pemesanan jadwal dengan layanan aktif.
     */
    public function create()
    {
        $services = Service::where('is_active', true)->get();

        return view('booking.create', compact('services'));
    }

    /**
     * Halaman konfirmasi: memvalidasi input dan cek bentrok jadwal sebelum disimpan.
     */
    public function confirm(Request $request)
    {
        $data = $this->validated($request);

        if ($this->isTaken($data)) {
            return redirect()
                ->route('booking.create')
                ->with('error', 'Jadwal sudah terisi, pilih jam lain.')
                ->withInput();
        }

        $service = Service::findOrFail($data['service_id']);

        return view('booking.confirm', compact('data', 'service'));
    }

    /**
     * CREATE (Simpan): Menyimpan reservasi baru ke database lalu mencatat ke file log.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($this->isTaken($data)) {
            return redirect()
                ->route('booking.create')
                ->with('error', 'Jadwal sudah terisi, pilih jam lain.')
                ->withInput();
        }

        // Total harga selalu diambil dari database agar tidak bisa dimanipulasi dari form
        $data['total'] = Service::findOrFail($data['service_id'])->price;

        $booking = $request->user()->bookings()->create($data);
        $this->writeLog("Reservasi #{$booking->id} dibuat oleh {$request->user()->email}");

        return redirect()->route('booking.success', $booking);
    }

    /**
     * Halaman berhasil: menampilkan tiket reservasi milik user yang bersangkutan.
     */
    public function success(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        return view('booking.success', compact('booking'));
    }

    /**
     * UPDATE (Pelanggan): Membatalkan reservasi milik sendiri.
     * Hanya diizinkan jika status masih 'menunggu' atau 'dikonfirmasi'.
     * Slot jadwal otomatis kembali tersedia karena isTaken() mengabaikan status 'batal'.
     */
    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! in_array($booking->status, ['menunggu', 'dikonfirmasi'], true)) {
            return back()->with('error', 'Reservasi ini tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'batal']);
        $this->writeLog("Reservasi #{$booking->id} dibatalkan oleh {$request->user()->email}");

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * PLUGIN DomPDF: Membuat dan mengunduh bukti reservasi dalam format PDF.
     * Template PDF berada di: resources/views/booking/pdf.blade.php
     */
    public function pdf(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        return Pdf::loadView('booking.pdf', compact('booking'))
            ->download("reservasi-{$booking->id}.pdf");
    }

    /**
     * READ (Admin): Menampilkan ringkasan status, grafik, daftar reservasi, dan log aktivitas.
     */
    public function dashboard()
    {
        $bookings = Booking::with(['user', 'service'])->latest()->get();

        // Hitung jumlah reservasi per status (dipakai untuk kartu ringkasan & Chart.js)
        $summary = [];
        foreach (Booking::STATUSES as $status) {
            $summary[$status] = $bookings->where('status', $status)->count();
        }

        // Ambil 5 baris log aktivitas terakhir dari file log
        $logs = Storage::exists(self::LOG_FILE)
            ? array_slice(explode("\n", trim(Storage::get(self::LOG_FILE))), -5)
            : [];

        return view('admin.dashboard', compact('bookings', 'summary', 'logs'));
    }

    /**
     * UPDATE (Admin): Memperbarui status reservasi (menunggu/dikonfirmasi/selesai/batal).
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Booking::STATUSES)],
        ]);

        $booking->update($data);
        $this->writeLog("Reservasi #{$booking->id} menjadi {$data['status']}");

        return back()->with('success', 'Status diperbarui.');
    }

    /**
     * Aturan validasi bersama untuk metode confirm() dan store().
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'service_id' => ['required', Rule::exists('services', 'id')->where('is_active', true)],
            'date' => 'required|date_format:Y-m-d|after:today',
            'time' => ['required', Rule::in(Booking::SLOTS)],
            'customer_name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[0-9+]{10,15}$/'],
            'note' => 'nullable|string|max:200',
        ]);
    }

    /**
     * Mengecek apakah tanggal & jam tersebut sudah dipakai reservasi aktif lain.
     */
    private function isTaken(array $data): bool
    {
        return Booking::whereDate('date', $data['date'])
            ->where('time', $data['time'])
            ->where('status', '!=', 'batal')
            ->exists();
    }

    /**
     * Menambahkan 1 baris catatan aktivitas ke file log.
     */
    private function writeLog(string $message): void
    {
        Storage::append(self::LOG_FILE, '[' . now()->format('d-m-Y H:i') . '] ' . $message);
    }
}
