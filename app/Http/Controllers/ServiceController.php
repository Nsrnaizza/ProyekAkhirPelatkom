<?php
namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

/** Halaman publik layanan dan CRUD layanan oleh admin */
class ServiceController extends Controller
{
    public function home() { return view('home', ['services' => Service::where('is_active', true)->take(3)->get()]); }
    public function catalog() { return view('services', ['services' => Service::where('is_active', true)->get()]); }
    public function index() { return view('admin.services', ['services' => Service::latest()->get()]); }
    public function create() { return view('admin.form', ['service' => new Service(['is_active' => true])]); }
    public function edit(Service $service) { return view('admin.form', compact('service')); }

    public function store(Request $request)
    {
        Service::create($this->validated($request));
        return redirect()->route('services.index')->with('success', 'Layanan ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));
        return redirect()->route('services.index')->with('success', 'Layanan diperbarui.');
    }

    public function destroy(Service $service)
    {
        // Layanan yang sudah pernah dipesan tidak boleh dihapus
        if ($service->bookings()->exists()) {
            return back()->with('error', 'Layanan sudah pernah dipesan. Nonaktifkan saja.');
        }
        $service->delete();
        return back()->with('success', 'Layanan dihapus.');
    }

    /** Aturan validasi yang dipakai store dan update */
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
