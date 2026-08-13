<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Akun Admin Utama MKP
        User::create([
            'name'     => 'Admin MKP',
            'email'    => 'admin@mkp.com',
            'password' => Hash::make('admin123'), // Password Admin
        ]);
    }
}
