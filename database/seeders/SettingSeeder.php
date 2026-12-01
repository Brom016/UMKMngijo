<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'site_name' => 'Katalog UMKM Kelurahan Ngijo',
            'village_name' => 'Kelurahan Ngijo',
            'site_description' => 'Katalog UMKM digital Kelurahan Ngijo, Kota Semarang. Temukan produk dan usaha lokal warga.',
            'address' => 'Kelurahan Ngijo, Kota Semarang',
            'contact' => null,
            'email' => null,
            'footer_text' => null,
            'hero_title' => 'Katalog UMKM Kelurahan Ngijo',
            'hero_description' => 'Temukan usaha lokal dan produk buatan warga Kelurahan Ngijo.',
            'seo_default_title' => 'Katalog UMKM Kelurahan Ngijo',
            'seo_default_description' => 'Katalog UMKM digital Kelurahan Ngijo, Kota Semarang.',
            'og_default_image' => null,
            'gsc_verification' => null,
            'ga4_id' => null,
        ] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
