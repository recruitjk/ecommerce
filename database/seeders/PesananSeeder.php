<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Produk;
use App\Models\Pesanan;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create a user
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Rizky Nur Fazri',
                'password' => bcrypt('password'),
                'nomor_handphone' => '087820923829',
                'kode_pos' => '16425',
                'kecamatan' => 'Beji',
                'kota' => 'Depok',
                'provinsi' => 'Jawa Barat',
                'alamat_lengkap' => 'Jl. Gotong Royong No 17E',
                'catatan' => 'Dekat mushola al mukhlisin',
            ]
        );

        // Get first product, or create a dummy one
        $produk = Produk::first();
        if (!$produk) {
            $produk = Produk::create([
                'nama' => 'Test Produk',
                'deskripsi' => 'Ini adalah produk test',
                'harga' => 500000,
                'gambar' => 'produk/test.jpg',
            ]);
        }

        // Create dummy pesanan
        Pesanan::create([
            'user_id' => $user->id,
            'produk_id' => $produk->id,
            'total_produk' => 2,
            'harga_total' => $produk->harga * 2,
            'status' => 'menunggu',
        ]);
    }
}
