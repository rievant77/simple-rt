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
        User::firstOrCreate(
            ['email' => 'admin@sirt.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'superuser',
                'jabatan' => 'Administrator Sistem',
            ]
        );

        // Ketua RT
        User::firstOrCreate(
            ['email' => 'maulana@sirt.com'],
            [
                'name' => 'Maulana Ishak Basyar',
                'password' => Hash::make('password'),
                'role' => 'ketua_rt',
                'jabatan' => 'Ketua RT 03',
            ]
        );

        // Wakil RT
        User::firstOrCreate(
            ['email' => 'deni@sirt.com'],
            [
                'name' => 'Deni Wisnu',
                'password' => Hash::make('password'),
                'role' => 'wakil_rt',
                'jabatan' => 'Wakil Ketua RT 03',
            ]
        );

        // Sekretaris
        User::firstOrCreate(
            ['email' => 'cindy@sirt.com'],
            [
                'name' => 'Cindy Berliani',
                'password' => Hash::make('password'),
                'role' => 'sekretaris',
                'jabatan' => 'Sekretaris RT 03',
            ]
        );

        // Bendahara
        User::firstOrCreate(
            ['email' => 'ripan@sirt.com'],
            [
                'name' => 'Ripan Hidayat',
                'password' => Hash::make('password'),
                'role' => 'bendahara',
                'jabatan' => 'Bendahara RT 03',
            ]
        );
    }
}
