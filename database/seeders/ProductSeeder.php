<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product; // Import Model Product

// database/seeders/ProductSeeder.php

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kaos Oblong PolySoft Hemat',
                'description' => 'Kaos katun PolySoft yang nyaman dan ekonomis.',
                'base_price' => 60000,
                'image_path' => 'img/FRONT.jpg', 
                'colors_images' => json_encode([
                    'white' => [
                        'front' => 'img/FRONT.jpg', 
                        'back' => 'img/B OVER.png',  // <-- PERBAIKAN DI SINI, PASTIKAN KUTIP DEPAN ADA
                    ],
                    'black' => [
                        'front' => 'img/BLACK.png', 
                        'back' => 'img/B BLACK.png',   
                    ],
                ]),
                'sizes_available' => ['S', 'M', 'L', 'XL'],
                'stock' => 120, 
            ],
            [
                'name' => 'Kaos Oversize Keren Custom',
                'description' => 'Tampil beda dengan kaos oversize modern.',
                'base_price' => 70000,
                'image_path' => 'img/P OVER.png',
                'colors_images' => json_encode([
                    'white' => [
                        'front' => 'img/P OVER.png',
                        'back' => 'img/B OVER.png', // <-- Pastikan ini juga benar
                    ],
                    'black' => [
                        'front' => 'img/OVER BLACK.png', 
                        'back' => 'img/B OVER BLACK.png',   
                    ],
                ]),
                'sizes_available' => ['M', 'L', 'XL'],
                'stock' => 120, 
            ],
            [
                'name' => 'Kaos Polo Kerah',
                'description' => 'Kaos polo berkerah yang rapi dan elegan.',
                'base_price' => 75000,
                'image_path' => 'img/F POLO.png',
                'colors_images' => json_encode([
                    'white' => [
                        'front' => 'img/F POLO.png',
                        'back' => 'img/B POLO.png',
                    ],
                    'black' => [
                        'front' => 'img/F POLO H.png', 
                        'back' => 'img/POLO H.png',
                    ],
                ]),
                'sizes_available' => ['S', 'M', 'L', 'XL'],
                'stock' => 120, 
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}