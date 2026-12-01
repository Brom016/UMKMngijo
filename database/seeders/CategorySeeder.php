<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Makanan' => 'Kuliner lokal dan makanan khas produksi warga desa.',
            'Minuman' => 'Minuman segar, kopi, dan minuman tradisional kelurahan.',
            'Kerajinan' => 'Hasil kerja tangan dan kerajinan lokal.',
            'Fashion' => 'Pakaian, aksesoris, dan busana kelurahan.',
            'Pertanian' => 'Hasil pertanian dan perkebunan warga.',
            'Jasa' => 'Layanan jasa lokal kelurahan.',
            'Lainnya' => 'Usaha lain yang belum masuk kategori di atas.',
        ] as $name => $desc) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $desc],
            );
        }
    }
}
