<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Design; // Import Model Design

class DesignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $designs = [
            [
                'name' => 'Logo Sablon Keren',
                'description' => 'Desain logo abstrak yang modern dan eye-catching.',
                'image_path' => 'designs/sample_logo1.png', // Contoh path, pastikan gambar ini ada
                'price' => 15000.00,
                'status' => 'approved',
                'user_id' => null, // Desain ini mungkin dari admin
            ],
            [
                'name' => 'Tulisan Custom "Hello World"',
                'description' => 'Desain tulisan sederhana untuk personalisasi.',
                'image_path' => 'designs/sample_text_design.png', // Contoh path
                'price' => 7000.00,
                'status' => 'approved',
                'user_id' => null,
            ],
            // Anda bisa tambahkan lebih banyak desain di sini
        ];

        foreach ($designs as $designData) {
            Design::create($designData);
        }
    }
}