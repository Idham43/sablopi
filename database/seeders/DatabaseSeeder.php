<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents; // Biarkan ini atau hapus jika tidak dipakai
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder-seeder yang telah dibuat
        $this->call([
            // Panggil ProductSeeder dan DesignSeeder
            ProductSeeder::class,
            DesignSeeder::class,
            
            // User Seeder yang sudah ada
            // Anda bisa biarkan factory ini untuk membuat 1 user default
            // Atau Anda bisa membuat UserSeeder terpisah jika ingin mengelola user lebih banyak
            // UserSeeder::class, // Jika Anda membuat UserSeeder terpisah
        ]);

        // Ini adalah cara langsung membuat 1 user, bisa dipindahkan ke UserSeeder atau biarkan di sini
        // Jika Anda ingin ini tetap ada dan tidak membuat UserSeeder, biarkan baris ini.
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Opsional: Untuk membuat beberapa user dummy lagi (jika dibutuhkan)
        // User::factory(10)->create(); 
    }
}