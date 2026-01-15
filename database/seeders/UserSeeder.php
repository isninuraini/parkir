<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus user dengan email ini jika sudah ada
        User::where('email', 'admin@parkir.com')->delete();
        
        // Buat user default
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@parkir.com',
            'password' => Hash::make('admin123'),
        ]);
        
        $this->command->info('User default berhasil dibuat!');
        $this->command->info('Email: admin@parkir.com');
        $this->command->info('Password: admin123');
    }
}
