<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Laporan;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        // Get user (use the one from PesananSeeder)
        $user = User::where('email', 'test@example.com')->first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Rizky Nur Fazri',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
                'nomor_handphone' => '087820923829',
            ]);
        }

        // Create dummy laporan
        Laporan::create([
            'user_id' => $user->id,
            'judul' => 'Keluhan Produk Rusak saat Pengiriman',
            'isi' => 'Halo, saya ingin melaporkan bahwa produk yang saya beli (Nubia REDMAGIC 11 Pro+) sampai dalam kondisi rusak. Layarnya retak dan tidak menyala sama sekali. Ini adalah pembelian pertama saya dan sangat mengecewakan. Saya mohon untuk segera diganti dengan produk yang baru atau diberikan pengembalian dana. Terima kasih.',
            'status' => 'baru',
        ]);
    }
}
