<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class DemoPackageSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $packages = [
            ['name' => 'DEMO - Photobox', 'slug' => 'demo-photobox', 'price' => 40000, 'duration_minutes' => 15, 'max_pax' => 2, 'extra_price_per_pax' => 15000, 'tagline' => 'Contoh paket untuk mencoba alur booking. Harga belum resmi.'],
            ['name' => 'DEMO - Self Photo', 'slug' => 'demo-self-photo', 'price' => 75000, 'duration_minutes' => 30, 'max_pax' => 2, 'extra_price_per_pax' => 20000, 'tagline' => 'Contoh paket untuk mencoba alur booking. Harga belum resmi.'],
            ['name' => 'DEMO - Foto Studio', 'slug' => 'demo-foto-studio', 'price' => 150000, 'duration_minutes' => 60, 'max_pax' => 4, 'extra_price_per_pax' => 25000, 'tagline' => 'Contoh paket untuk mencoba alur booking. Harga belum resmi.'],
        ];

        foreach ($packages as $package) {
            Package::firstOrCreate(['slug' => $package['slug']], $package + [
                'benefit' => 'Paket contoh untuk pengujian. Detail layanan perlu dikonfirmasi admin.',
                'is_active' => true,
            ]);
        }
    }
}
