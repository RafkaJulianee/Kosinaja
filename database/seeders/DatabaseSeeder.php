<?php

namespace Database\Seeders;

use App\Models\AdminKos;
use App\Models\AdminSuper;
use App\Models\Penghuni;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        AdminSuper::updateOrCreate(
            ['email' => 'admin-super@gmail.com'],
            [
                'nama' => 'Admin Super',
                'password' => Hash::make('123456'),
            ]
        );

        AdminSuper::updateOrCreate(
            ['email' => 'rafka@gmail.com'],
            [
                'nama' => 'Rafka',
                'password' => Hash::make('123456'),
            ]
        );

        AdminKos::updateOrCreate(
            ['email' => 'admin-kos@gmail.com'],
            [
                'nama' => 'Admin Kos',
                'password' => Hash::make('123456'),
                'status_akun' => 'aktif',
            ]
        );

        Penghuni::updateOrCreate(
            ['email' => 'penghuni@gmail.com'],
            [
                'nama' => 'Penghuni Kos',
                'password' => Hash::make('123456'),
                'status_akun' => 'aktif',
            ]
        );
    }
}
