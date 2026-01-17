<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Superuser
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sirt.com',
            'password' => Hash::make('password'),
            'role' => 'superuser',
            'jabatan' => 'Administrator Sistem',
        ]);

        // Ketua RT
        User::create([
            'name' => 'Maulana Ishak Basyar',
            'email' => 'maulana@sirt.com',
            'password' => Hash::make('password'),
            'role' => 'ketua_rt',
            'jabatan' => 'Ketua RT 03',
        ]);

        // Wakil RT
        User::create([
            'name' => 'Deni Wisnu',
            'email' => 'deni@sirt.com',
            'password' => Hash::make('password'),
            'role' => 'wakil_rt',
            'jabatan' => 'Wakil Ketua RT 03',
        ]);

        // Sekretaris
        User::create([
            'name' => 'Cindy Berliani',
            'email' => 'cindy@sirt.com',
            'password' => Hash::make('password'),
            'role' => 'sekretaris',
            'jabatan' => 'Sekretaris RT 03',
        ]);

        // Bendahara
        User::create([
            'name' => 'Ripan Hidayat',
            'email' => 'ripan@sirt.com',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
            'jabatan' => 'Bendahara RT 03',
        ]);
    }
}
