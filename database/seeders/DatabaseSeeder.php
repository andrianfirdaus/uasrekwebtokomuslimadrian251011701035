<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Fashion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Fashion',
                'password' => Hash::make('admin123'),
            ]
        );

        $items = [
            [
                'id_fashion' => 'FSH-001',
                'gambar' => 'fashions/sahb-black.jpg',
                'nama_item' => 'Sahb Cloud Weave Long Sleeve Shirt - Black',
                'ukuran' => 'M, L, XL',
                'warna' => 'Hitam (Black)',
                'brand' => 'Duha Muslimwear',
            ],
            [
                'id_fashion' => 'FSH-002',
                'gambar' => 'fashions/sahb-olive.jpg',
                'nama_item' => 'Sahb Cloud Weave Long Sleeve Shirt - Olive',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Hijau Olive (Olive Green)',
                'brand' => 'Duha Muslimwear',
            ],
            [
                'id_fashion' => 'FSH-003',
                'gambar' => 'fashions/sahb-beige.jpg',
                'nama_item' => 'Sahb Cloud Weave Long Sleeve Shirt - Beige',
                'ukuran' => 'M, L, XL',
                'warna' => 'Krem (Beige)',
                'brand' => 'Duha Muslimwear',
            ],
            [
                'id_fashion' => 'FSH-004',
                'gambar' => 'fashions/sahb-blue.jpg',
                'nama_item' => 'Sahb Cloud Weave Long Sleeve Shirt - Sky Blue',
                'ukuran' => 'S, M, L',
                'warna' => 'Biru Muda (Sky Blue)',
                'brand' => 'Duha Muslimwear',
            ],
            [
                'id_fashion' => 'FSH-005',
                'gambar' => 'fashions/numair-black.jpg',
                'nama_item' => 'Numair Shirt Long Sleeve',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Hitam Pekat',
                'brand' => 'Duha Muslimwear',
            ],
        ];

        foreach ($items as $item) {
            Fashion::updateOrCreate(['id_fashion' => $item['id_fashion']], $item);
        }
    }
}
