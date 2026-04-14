<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. BUAT USER (Untuk Login)
        $user = DB::table('users')->where('email', 'admin@gmail.com')->first();
        if (!$user) {
            DB::table('users')->insert([
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================================
        // 2. BUAT DATA BRAND
        // ==========================================
        $brands = [
            ['name' => 'Kripik Tempe Rohani', 'logo_url' => 'logo brand rohani.png'],
            ['name' => 'Kripik Tempe Sari Rasa', 'logo_url' => 'logo brand sari rasa.jpeg'],
            ['name' => 'Kripik Tempe Rudi', 'logo_url' => 'logo brand rudi.jpg'],
            ['name' => 'Kripik Tempe Sinar Makmur', 'logo_url' => 'logo brand sinar makmur.jpg'],
            ['name' => 'Kripik Tempe Sanan Choir', 'logo_url' => 'logo brand sanan choir.jpg'],
            ['name' => 'Kripik Tempe Deny', 'logo_url' => 'logo brand denny.png'],
        ];

        foreach ($brands as $brand) {
            // Cek agar tidak duplikat
            $exist = DB::table('brands')->where('name', $brand['name'])->first();
            if (!$exist) {
                DB::table('brands')->insert([
                    'name' => $brand['name'],
                    'logo_url' => $brand['logo_url'],
                    'description' => 'Kripik tempe asli Malang kualitas terbaik.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Ambil ID Brand
        $rohaniId = DB::table('brands')->where('name', 'Kripik Tempe Rohani')->value('id');
        $sariRasaId = DB::table('brands')->where('name', 'Kripik Tempe Sari Rasa')->value('id');
        $rudiId = DB::table('brands')->where('name', 'Kripik Tempe Rudi')->value('id');
        $sinarId = DB::table('brands')->where('name', 'Kripik Tempe Sinar Makmur')->value('id');
        $choirId = DB::table('brands')->where('name', 'Kripik Tempe Sanan Choir')->value('id');
        $denyId = DB::table('brands')->where('name', 'Kripik Tempe Deny')->value('id');

        // ==========================================
        // 3. BUAT DATA PRODUK (SESUAI NAMA FILE GAMBAR ANDA)
        // ==========================================
        
        // Hapus data produk lama
        DB::table('products')->truncate();

        $products = [
            // --- 1. ROHANI ---
            // Best Seller
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 15000, 'variant' => 'Original', 'image_url' => 'gambar kripik tempe rohani ori.png'],
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 16000, 'variant' => 'Balado', 'image_url' => 'gambar kripik tempe rohani balado.png'],
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 16000, 'variant' => 'Barbeque', 'image_url' => 'gambar kripik tempe rohani barbeque.png'],
            // Promo & Lainnya
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 17000, 'variant' => 'Keju', 'image_url' => 'gambar kripik tempe rohani keju.png'],
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 17000, 'variant' => 'Sapi Panggang', 'image_url' => 'gambar kripik tempe rohani sapi panggang.png'],
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 17000, 'variant' => 'Rumput Laut', 'image_url' => 'gambar kripik tempe rohani rumput laut.png'],
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 16000, 'variant' => 'Jagung Bakar', 'image_url' => 'gambar kripik tempe rohani jagung bakar.png'],
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 16000, 'variant' => 'Lada Hitam', 'image_url' => 'gambar kripik tempe rohani lada hitam.png'],
            ['brand_id' => $rohaniId, 'name' => 'Kripik Tempe Rohani', 'price' => 16000, 'variant' => 'Pedas Manis', 'image_url' => 'gambar kripik tempe rohani pedas manis.png'],

            // --- 2. SARI RASA ---
            // Best Seller
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 14000, 'variant' => 'Original', 'image_url' => 'gambar kripik tempe sari rasa ori.png'],
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 15500, 'variant' => 'Pizza', 'image_url' => 'gambar kripik tempe sari rasa pizza.png'],
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 15000, 'variant' => 'Balado', 'image_url' => 'gambar kripik tempe sari rasa balado.png'],
            // Promo & Lainnya
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 16000, 'variant' => 'Keju', 'image_url' => 'gambar kripik tempe sari rasa keju.png'],
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 15000, 'variant' => 'Barbeque', 'image_url' => 'gambar kripik tempe sari rasa barbeque.png'],
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 15000, 'variant' => 'Ayam Bawang', 'image_url' => 'gambar kripik tempe sari rasa ayam bawang.png'],
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 15000, 'variant' => 'Pedas Manis', 'image_url' => 'gambar kripik tempe sari rasa pedas manis.png'],
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 15000, 'variant' => 'Rumput Laut', 'image_url' => 'gambar kripik tempe sari rasa rumput laut.png'],
            ['brand_id' => $sariRasaId, 'name' => 'Kripik Tempe Sari Rasa', 'price' => 15000, 'variant' => 'Teriyaki', 'image_url' => 'gambar kripik tempe sari rasa teriyaki.png'],

            // --- 3. RUDI ---
            // Best Seller
            ['brand_id' => $rudiId, 'name' => 'Kripik Tempe Rudi', 'price' => 13500, 'variant' => 'Original', 'image_url' => 'gambar kripik tempe rudi ori.png'],
            ['brand_id' => $rudiId, 'name' => 'Kripik Tempe Rudi', 'price' => 14500, 'variant' => 'Balado', 'image_url' => 'gambar kripik tempe rudi balado.png'],
            ['brand_id' => $rudiId, 'name' => 'Kripik Tempe Rudi', 'price' => 14500, 'variant' => 'Jagung Manis', 'image_url' => 'gambar kripik tempe rudi jagung manis.png'],
            // Promo & Lainnya
            ['brand_id' => $rudiId, 'name' => 'Kripik Tempe Rudi', 'price' => 16000, 'variant' => 'Sambel Setan', 'image_url' => 'gambar kripik tempe rudi sambel setan.png'],
            ['brand_id' => $rudiId, 'name' => 'Kripik Tempe Rudi', 'price' => 15000, 'variant' => 'Barbeque', 'image_url' => 'gambar kripik tempe rudi barbeque.png'],
            ['brand_id' => $rudiId, 'name' => 'Kripik Tempe Rudi', 'price' => 15000, 'variant' => 'Pedas Manis', 'image_url' => 'gambar kripik tempe rudi pedas manis.png'],

            // --- 4. SINAR MAKMUR ---
            // Best Seller
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 14000, 'variant' => 'Original', 'image_url' => 'gambar kripik tempe sinar makmur ori.png'],
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 15000, 'variant' => 'Jagung Manis', 'image_url' => 'gambar kripik tempe sinar makmur jagung manis.png'], // Diganti jadi jagung manis karena gambar jagung bakar tidak ada di list
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 15500, 'variant' => 'Ayam Bakar', 'image_url' => 'gambar kripik tempe sinar makmur ayam bakar.png'], // Diganti Ayam Bakar karena file ada
            // Promo
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 16000, 'variant' => 'Jeruk Purut', 'image_url' => 'gambar kripik tempe sinar makmur jeruk purut.png'],
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 15000, 'variant' => 'Balado', 'image_url' => 'gambar kripik tempe sinar makmur balado.png'],
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 15000, 'variant' => 'Barbeque', 'image_url' => 'gambar kripik tempe sinar makmur barbeque.png'],
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 15000, 'variant' => 'Lada Hitam', 'image_url' => 'gambar kripik tempe sinar makmur lada hitam.png'],
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 15000, 'variant' => 'Pedas Manis', 'image_url' => 'gambar kripik tempe sinar makmur pedas manis.png'],
            ['brand_id' => $sinarId, 'name' => 'Kripik Tempe Sinar Makmur', 'price' => 15000, 'variant' => 'Sambel Dower', 'image_url' => 'gambar kripik tempe sinar makmur sambel dower.png'],

            // --- 5. SANAN CHOIR ---
            // Best Seller
            ['brand_id' => $choirId, 'name' => 'Kripik Tempe Sanan Choir', 'price' => 14500, 'variant' => 'Original', 'image_url' => 'gambar kripik tempe sanan choir original.png'], // Sesuaikan nama file
            ['brand_id' => $choirId, 'name' => 'Kripik Tempe Sanan Choir', 'price' => 15500, 'variant' => 'Balado', 'image_url' => 'gambar kripik tempe sanan choir balado.png'],
            ['brand_id' => $choirId, 'name' => 'Kripik Tempe Sanan Choir', 'price' => 15500, 'variant' => 'Jagung Manis', 'image_url' => 'gambar kripik tempe sanan choir jagung manis.png'],
            // Promo
            ['brand_id' => $choirId, 'name' => 'Kripik Tempe Sanan Choir', 'price' => 16000, 'variant' => 'Barbeque', 'image_url' => 'gambar kripik tempe sanan choir barbeque.png'],
            ['brand_id' => $choirId, 'name' => 'Kripik Tempe Sanan Choir', 'price' => 16000, 'variant' => 'Pedas Manis', 'image_url' => 'gambar kripik tempe sanan choir pedas manis.png'],

            // --- 6. DENY ---
            // Best Seller
            ['brand_id' => $denyId, 'name' => 'Kripik Tempe Deny', 'price' => 15000, 'variant' => 'Original', 'image_url' => 'gambar kripik tempe denny ori.png'],
            ['brand_id' => $denyId, 'name' => 'Kripik Tempe Deny', 'price' => 16000, 'variant' => 'Ayam Bawang', 'image_url' => 'gambar kripik tempe denny ayam bawang.png'],
            ['brand_id' => $denyId, 'name' => 'Kripik Tempe Deny', 'price' => 16000, 'variant' => 'Keju', 'image_url' => 'gambar kripik tempe denny keju.png'],
            // Promo
            ['brand_id' => $denyId, 'name' => 'Kripik Tempe Deny', 'price' => 16000, 'variant' => 'Barbeque', 'image_url' => 'gambar kripik tempe denny barbeque.png'],
            ['brand_id' => $denyId, 'name' => 'Kripik Tempe Deny', 'price' => 15500, 'variant' => 'Balado', 'image_url' => 'gambar kripik tempe denny balado.png'],
            ['brand_id' => $denyId, 'name' => 'Kripik Tempe Deny', 'price' => 15500, 'variant' => 'Pedas Manis', 'image_url' => 'gambar kripik tempe denny pedas manis.png'],
        ];

        foreach ($products as $prod) {
            DB::table('products')->insert([
                'brand_id' => $prod['brand_id'],
                'name' => $prod['name'],
                'price' => $prod['price'],
                'variant' => $prod['variant'],
                'image_url' => $prod['image_url'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}