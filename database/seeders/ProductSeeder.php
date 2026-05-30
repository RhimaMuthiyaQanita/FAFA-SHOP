<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $hijab    = Category::where('slug', 'koleksi-hijab')->first();
        $segar    = Category::where('slug', 'bunga-segar')->first();
        $kering   = Category::where('slug', 'kering-awetan')->first();
        $kreatif  = Category::where('slug', 'kreatif')->first();
        $kuliner  = Category::where('slug', 'kuliner')->first();
        $lifestyle= Category::where('slug', 'lifestyle')->first();
        $artifis  = Category::where('slug', 'artifisial')->first();
        $lainnya  = Category::where('slug', 'lainnya')->first();

        // === HIJAB ===
        $hijabProducts = [
            ['name' => 'Pashmina Kaos/Jersey',    'material' => 'Elastis, dingin, flowy',             'price_min' => 35000,  'price_max' => 75000,   'recommendation' => 'Daily / Hangout'],
            ['name' => 'Pashmina Silk/Satin',      'material' => 'Mengkilap, mewah, elegan',           'price_min' => 45000,  'price_max' => 120000,  'recommendation' => 'Pesta / Formal'],
            ['name' => 'Pashmina Plisket',         'material' => 'Bertekstur lipatan, ironless',       'price_min' => 25000,  'price_max' => 55000,   'recommendation' => 'Casual'],
            ['name' => 'Segi Empat Paris Premium', 'material' => 'Tipis tapi tegak, mudah dibentuk',  'price_min' => 15000,  'price_max' => 50000,   'recommendation' => 'Harian / Sekolah'],
            ['name' => 'Segi Empat Bella Square',  'material' => 'Polycotton, lembut, murah meriah',  'price_min' => 12000,  'price_max' => 30000,   'recommendation' => 'Harian / Kuliah'],
            ['name' => 'Segi Empat Voal Polos',    'material' => 'Premium, tidak menerawang, tegak',  'price_min' => 35000,  'price_max' => 150000,  'recommendation' => 'Kantor / Formal'],
            ['name' => 'Voal Motif Digital Print', 'material' => 'Desain eksklusif, bahan voal',      'price_min' => 150000, 'price_max' => 450000,  'recommendation' => 'Kado / Acara Penting'],
            ['name' => 'Bergo Instan Jersey',      'material' => 'Praktis, langsung pakai',           'price_min' => 25000,  'price_max' => 85000,   'recommendation' => 'Olahraga / Harian'],
            ['name' => "Khimar Syar'i",            'material' => 'Menutup dada, bahan ceruty/wolfis', 'price_min' => 65000,  'price_max' => 250000,  'recommendation' => "Ibadah / Syar'i Event"],
        ];

        foreach ($hijabProducts as $i => $p) {
            Product::create([
                'category_id'    => $hijab->id,
                'name'           => $p['name'],
                'slug'           => Str::slug($p['name']) . '-' . ($i + 1),
                'description'    => $p['material'],
                'material'       => $p['material'],
                'recommendation' => $p['recommendation'],
                'price_min'      => $p['price_min'],
                'price_max'      => $p['price_max'],
                'price'          => $p['price_min'],
                'stock'          => rand(5, 50),
                'is_bestseller'  => $i < 4,
            ]);
        }

        // === BUKET ===
        $buketProducts = [
            // Bunga Segar
            ['cat' => $segar,    'name' => 'Single Rose',           'desc' => "1 tangkai mawar + baby's breath",   'price_min' => 25000,  'price_max' => 45000,   'bs' => true],
            ['cat' => $segar,    'name' => 'Small Bouquet',         'desc' => '3-5 tangkai bunga + filler',        'price_min' => 85000,  'price_max' => 150000,  'bs' => true],
            ['cat' => $segar,    'name' => 'Medium Bouquet',        'desc' => '10-12 tangkai bunga kombinasi',     'price_min' => 200000, 'price_max' => 450000,  'bs' => true],
            ['cat' => $segar,    'name' => 'Premium Bouquet',       'desc' => '20+ tangkai (Mawar Impor/Ecuador)', 'price_min' => 600000, 'price_max' => 1500000, 'bs' => false],
            // Kering & Awetan
            ['cat' => $kering,   'name' => 'Mini Dried Flower',     'desc' => 'Bunga kering untuk kado kecil',    'price_min' => 35000,  'price_max' => 75000,   'bs' => false],
            ['cat' => $kering,   'name' => 'Standard Dried Flower', 'desc' => 'Sola, Lagurus, & Preserved Rose',  'price_min' => 150000, 'price_max' => 350000,  'bs' => false],
            ['cat' => $kering,   'name' => 'Bunga dalam Dome',      'desc' => 'Bunga awetan dalam wadah kaca',    'price_min' => 250000, 'price_max' => 600000,  'bs' => false],
            // Kreatif
            ['cat' => $kreatif,  'name' => 'Buket Snack (Kecil)',   'desc' => 'Snack minimarket standar',         'price_min' => 40000,  'price_max' => 85000,   'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Snack (Besar)',   'desc' => 'Tower snack / snack premium',      'price_min' => 100000, 'price_max' => 250000,  'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Uang (Jasa)',     'desc' => 'Hanya jasa rangkai (per lembar)',  'price_min' => 75000,  'price_max' => 250000,  'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Boneka',          'desc' => 'Boneka wisuda atau karakter',      'price_min' => 50000,  'price_max' => 150000,  'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Kosmetik',        'desc' => 'Produk skincare/makeup',           'price_min' => 150000, 'price_max' => 500000,  'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Balon',           'desc' => 'Balon transparan besar + isi',     'price_min' => 100000, 'price_max' => 450000,  'bs' => false],
            // Kuliner
            ['cat' => $kuliner,  'name' => 'Buket Cokelat',         'desc' => 'Ferrero Rocher / Silverqueen',     'price_min' => 100000, 'price_max' => 400000,  'bs' => false],
            ['cat' => $kuliner,  'name' => 'Buket Buah Segar',      'desc' => 'Stroberi, anggur, apel potong',   'price_min' => 150000, 'price_max' => 350000,  'bs' => false],
            ['cat' => $kuliner,  'name' => 'Buket Kopi/Minuman',    'desc' => 'Botol kopi atau kaleng soda',      'price_min' => 80000,  'price_max' => 200000,  'bs' => false],
            // Lifestyle
            ['cat' => $lifestyle,'name' => 'Buket Hijab',           'desc' => '2-5 hijab dibentuk kelopak',       'price_min' => 120000, 'price_max' => 300000,  'bs' => false],
            ['cat' => $lifestyle,'name' => 'Buket Alat Tulis',      'desc' => 'Stationery estetik',               'price_min' => 75000,  'price_max' => 180000,  'bs' => false],
            ['cat' => $lifestyle,'name' => 'Buket Rokok / Vape',    'desc' => 'Kado khusus pria',                 'price_min' => 150000, 'price_max' => 500000,  'bs' => false],
            // Artifisial
            ['cat' => $artifis,  'name' => 'Buket Flanel',          'desc' => 'Bunga dari kain flanel',           'price_min' => 35000,  'price_max' => 100000,  'bs' => false],
            ['cat' => $artifis,  'name' => 'Buket Rajut (Crochet)', 'desc' => 'Handmade benang rajut',            'price_min' => 50000,  'price_max' => 350000,  'bs' => false],
            ['cat' => $artifis,  'name' => 'Buket Sabun',           'desc' => 'Wangi dan bisa dipakai mandi',     'price_min' => 100000, 'price_max' => 250000,  'bs' => false],
            ['cat' => $artifis,  'name' => 'Buket Kawat Bulu',      'desc' => 'Pipe cleaner colorful',            'price_min' => 45000,  'price_max' => 150000,  'bs' => false],
            // Lainnya
            ['cat' => $lainnya,  'name' => 'Buket Foto',            'desc' => 'Penjepit foto kenangan',           'price_min' => 60000,  'price_max' => 150000,  'bs' => false],
            ['cat' => $lainnya,  'name' => 'Buket Logam Mulia',     'desc' => 'Jasa rangkai emas mini (Antam)',   'price_min' => 100000, 'price_max' => 250000,  'bs' => false],
        ];

        foreach ($buketProducts as $i => $p) {
            Product::create([
                'category_id'    => $p['cat']->id,
                'name'           => $p['name'],
                'slug'           => Str::slug($p['name']) . '-b' . ($i + 1),
                'description'    => $p['desc'],
                'material'       => $p['cat']->name,
                'recommendation' => $p['cat']->name,
                'price_min'      => $p['price_min'],
                'price_max'      => $p['price_max'],
                'price'          => $p['price_min'],
                'stock'          => rand(3, 20),
                'is_bestseller'  => $p['bs'],
            ]);
        }
    }
}
