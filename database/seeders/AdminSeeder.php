<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin; // ← WAJIB

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'nama' => 'Saskia',
            'email' => 'saskia@gmail.com',
            'password' => bcrypt('kia123'),
            'alamat' => 'Rancamanyar',
            'no_telp' => '089668385554',
        ]);
    }
}
