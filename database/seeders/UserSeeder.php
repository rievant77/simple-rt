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
            'email' => 'admin@sirt.local',
            'password' => Hash::make('password'),
            'role' => 'superuser',
            'jabatan' => 'Administrator Sistem',
        ]);

        // Ketua RT
        User::create([
            'name' => 'Bpk. Haji Sudirman',
            'email' => 'ketua@sirt.local',
            'password' => Hash::make('password'),
            'role' => 'ketua_rt',
            'jabatan' => 'Ketua RT 05',
        ]);

        // Sekretaris
        User::create([
            'name' => 'Ibu Siti Rahayu',
            'email' => 'sekretaris@sirt.local',
            'password' => Hash::make('password'),
            'role' => 'sekretaris',
            'jabatan' => 'Sekretaris RT 05',
        ]);

        // Bendahara
        User::create([
            'name' => 'Bpk. Ahmad Yusuf',
            'email' => 'bendahara@sirt.local',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
            'jabatan' => 'Bendahara RT 05',
        ]);
    }
}
