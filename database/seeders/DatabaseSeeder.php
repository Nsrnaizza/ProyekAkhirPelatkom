<?php
namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh: [nama, email, role]
        foreach ([['Admin', 'admin@salon.test', 'admin'], ['Sari', 'user@salon.test', 'user']] as [$name, $email, $role]) {
            User::forceCreate(['name' => $name, 'email' => $email, 'role' => $role, 'password' => 'password']);
        }
        // Layanan contoh: [nama, deskripsi, harga, durasi]
        $services = [
            ['Potong Rambut', 'Potong dan penataan sesuai bentuk wajah.', 60000, 45],
            ['Creambath', 'Perawatan rambut dengan pijat kepala.', 85000, 60],
            ['Manicure & Pedicure', 'Perawatan kuku tangan dan kaki.', 120000, 90],
        ];
        foreach ($services as [$name, $description, $price, $duration]) {
            Service::create(compact('name', 'description', 'price', 'duration'));
        }
    }
}
