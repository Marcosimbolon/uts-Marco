<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // trait ini opsional, bisa dipertahankan atau dihapus
    use WithoutModelEvents; 

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'fitopalaska',
            'email' => 'palaska12@gmail.com',
            'password' => bcrypt('fito'),
            ]); // Ganti dengan password yang Anda mau
        $this->call([
            CategorySeeder::class,
            PostSeeder::class, // BARIS INI DITAMBAHKAN
        ]);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}