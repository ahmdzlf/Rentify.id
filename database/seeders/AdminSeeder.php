<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus admin lama jika ada
        User::where('email', 'admin@rentify.com')->delete();
        
        // Buat admin baru
        User::create([
            'name' => 'Admin Rentify',
            'email' => 'admin@rentify.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);
    }
}