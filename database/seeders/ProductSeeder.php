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
        // Hapus data produk buket lama
        $buketSlugs = Category::whereNotIn('slug', ['koleksi-hijab'])->pluck('id');
        Product::whereIn('category_id', $buketSlugs)->forceDelete();

        $segar    = Category::where('slug', 'bunga-segar')->first();
        $kering   = Category::where('slug', 'kering-awetan')->first();
        $kreatif  = Category::where('slug', 'kreatif')->first();
        $kuliner  = Category::where('slug', 'kuliner')->first();
        $lifestyle= Category::where('slug', 'lifestyle')->first();
        $artifis  = Category::where('slug', 'artifisial')->first();
        $lainnya  = Category::where('slug', 'lainnya')->first();
        $hijab    = Category::where('slug', 'koleksi-hijab')->first();

        // === HIJAB ===
        $hijabProducts = [
            ['name' => 'Pashmina Kaos/Jersey',    'material' => 'Elastis, dingin, flowy',             'price' => 35000,  'price_max' => 75000,   'recommendation' => 'Daily / Hangout'],
            ['name' => 'Pashmina Silk/Satin',      'material' => 'Mengkilap, mewah, elegan',           'price' => 45000,  'price_max' => 120000,  'recommendation' => 'Pesta / Formal'],
            ['name' => 'Pashmina Plisket',         'material' => 'Bertekstur lipatan, ironless',       'price' => 25000,  'price_max' => 55000,   'recommendation' => 'Casual'],
            ['name' => 'Segi Empat Paris Premium', 'material' => 'Tipis tapi tegak, mudah dibentuk',  'price' => 15000,  'price_max' => 50000,   'recommendation' => 'Harian / Sekolah'],
            ['name' => 'Segi Empat Bella Square',  'material' => 'Polycotton, lembut, murah meriah',  'price' => 12000,  'price_max' => 30000,   'recommendation' => 'Harian / Kuliah'],
            ['name' => 'Segi Empat Voal Polos',    'material' => 'Premium, tidak menerawang, tegak',  'price' => 35000,  'price_max' => 150000,  'recommendation' => 'Kantor / Formal'],
            ['name' => 'Voal Motif Digital Print', 'material' => 'Desain eksklusif, bahan voal',      'price' => 150000, 'price_max' => 450000,  'recommendation' => 'Kado / Acara Penting'],
            ['name' => 'Bergo Instan Jersey',      'material' => 'Praktis, langsung pakai',           'price' => 25000,  'price_max' => 85000,   'recommendation' => 'Olahraga / Harian'],
            ['name' => "Khimar Syar'i",            'material' => 'Menutup dada, bahan ceruty/wolfis', 'price' => 65000,  'price_max' => 250000,  'recommendation' => "Ibadah / Syar'i Event"],
        ];

        if (Product::where('category_id', $hijab->id)->count() === 0) {
            foreach ($hijabProducts as $i => $p) {
                Product::create([
                    'category_id'    => $hijab->id,
                    'name'           => $p['name'],
                    'slug'           => Str::slug($p['name']) . '-' . ($i + 1),
                    'description'    => $p['material'],
                    'material'       => $p['material'],
                    'recommendation' => $p['recommendation'],
                    'price_min'      => $p['price'],
                    'price_max'      => $p['price_max'],
                    'price'          => $p['price'],
                    'stock'          => rand(5, 50),
                    'is_bestseller'  => $i < 4,
                ]);
            }
        }

        // === BUKET (harga min & max diupdate dari Excel) ===
        $buketProducts = [
            // Bunga Segar
            ['cat' => $segar,    'name' => 'Single Rose',          'desc' => "Buket manis yang terdiri dari satu tangkai mawar cantik berpadu dengan bunga baby's breath, sangat cocok untuk mengungkapkan kasih sayang yang sederhana.", 'min' => 25000,   'max' => 45000,   'price' => 25000,   'bs' => true],
            ['cat' => $segar,    'name' => 'Small Bouquet',         'desc' => 'Rangkaian mungil nan elegan yang memadukan 3 hingga 5 tangkai bunga segar pilihan beserta daun pengisi (filler) untuk mempermanis tampilannya.',            'min' => 85000,   'max' => 150000,  'price' => 85000,   'bs' => true],
            ['cat' => $segar,    'name' => 'Medium Bouquet',        'desc' => 'Buket berukuran sedang yang berisi 10 hingga 12 tangkai kombinasi berbagai macam bunga segar menawan untuk merayakan momen spesial Anda.',                   'min' => 200000,  'max' => 450000,  'price' => 200000,  'bs' => true],
            ['cat' => $segar,    'name' => 'Premium Bouquet',       'desc' => 'Rangkaian bunga eksklusif berisi lebih dari 20 tangkai mawar impor atau varietas Ecuador berkualitas tinggi yang memancarkan kemewahan paripurna.',          'min' => 600000,  'max' => 1500000, 'price' => 600000,  'bs' => false],
            // Kering & Awetan
            ['cat' => $kering,   'name' => 'Mini Dried Flower',     'desc' => 'Buket berukuran mini yang dirangkai dari bunga-bunga kering estetik, menjadikannya pilihan kado kecil yang tahan lama dan tidak akan layu.',                'min' => 35000,   'max' => 75000,   'price' => 35000,   'bs' => false],
            ['cat' => $kering,   'name' => 'Bunga dalam Dome',      'desc' => 'Hiasan bunga awetan indah yang ditata rapi di dalam wadah kubah kaca transparan (dome) untuk memberikan kesan elegan dan abadi.',                           'min' => 250000,  'max' => 600000,  'price' => 250000,  'bs' => false],
            // Kreatif
            ['cat' => $kreatif,  'name' => 'Buket Snack (Kecil)',   'desc' => 'Bingkisan kreatif yang tersusun dari aneka jajanan minimarket standar favorit, sangat pas untuk kejutan ringan bagi teman atau sahabat.',                   'min' => 40000,   'max' => 85000,   'price' => 40000,   'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Snack (Besar)',   'desc' => 'Rangkaian camilan berukuran besar berbentuk menara yang berisi aneka pilihan jajanan premium untuk memanjakan lidah penerimanya.',                          'min' => 100000,  'max' => 250000,  'price' => 100000,  'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Uang (Jasa)',     'desc' => 'Layanan jasa profesional untuk merangkai lembaran uang asli menjadi bentuk buket yang cantik dan rapi, dengan tarif yang dihitung berdasarkan jumlah lembaran.', 'min' => 75000, 'max' => 250000,  'price' => 75000,   'bs' => false],
            ['cat' => $kreatif,  'name' => 'Buket Boneka',          'desc' => 'Hadiah menggemaskan berupa rangkaian boneka karakter atau boneka wisuda yang dibalut dengan kertas pembungkus buket nan cantik.',                           'min' => 50000,   'max' => 150000,  'price' => 50000,   'bs' => false],
            // Kuliner
            ['cat' => $kuliner,  'name' => 'Buket Cokelat',         'desc' => 'Susunan cokelat lezat bernilai premium seperti Ferrero Rocher atau Silverqueen yang dirangkai layaknya kelopak bunga untuk kado romantis.',                 'min' => 100000,  'max' => 400000,  'price' => 100000,  'bs' => false],
            ['cat' => $kuliner,  'name' => 'Buket Kopi/Minuman',    'desc' => 'Kreasi buket unik yang menggabungkan beberapa botol kopi atau kaleng minuman soda favorit untuk menyegarkan hari orang tersayang.',                         'min' => 80000,   'max' => 200000,  'price' => 80000,   'bs' => false],
            // Lifestyle
            ['cat' => $lifestyle,'name' => 'Buket Hijab',           'desc' => 'Rangkaian 2 hingga 5 buah kain hijab yang dibentuk dengan sangat teliti menyerupai kelopak bunga mekar untuk kado yang fungsional sekaligus indah.',        'min' => 120000,  'max' => 300000,  'price' => 120000,  'bs' => false],
            ['cat' => $lifestyle,'name' => 'Buket Alat Tulis',      'desc' => 'Buket edukatif yang berisi ragam perlengkapan alat tulis (stationery) berdesain estetik, sangat cocok diberikan sebagai hadiah kelulusan atau kenaikan kelas.', 'min' => 75000, 'max' => 180000,  'price' => 75000,   'bs' => false],
            ['cat' => $lifestyle,'name' => 'Buket Rokok / Vape',    'desc' => 'Alternatif kado khusus pria yang berisi susunan rokok atau perlengkapan vape yang ditata sedemikian rupa menjadi buket yang maskulin.',                     'min' => 150000,  'max' => 500000,  'price' => 150000,  'bs' => false],
            // Artifisial
            ['cat' => $artifis,  'name' => 'Buket Flanel',          'desc' => 'Kumpulan replika bunga cantik berwarna-warni yang dibuat secara manual dari bahan kain flanel yang lembut dan tidak akan pernah layu.',                     'min' => 35000,   'max' => 100000,  'price' => 35000,   'bs' => false],
            ['cat' => $artifis,  'name' => 'Buket Rajut (Crochet)', 'desc' => 'Rangkaian bunga buatan tangan yang dirajut dengan penuh ketelitian menggunakan benang rajut berkualitas, memberikan kesan hangat dan sangat personal.',      'min' => 50000,   'max' => 350000,  'price' => 50000,   'bs' => false],
            ['cat' => $artifis,  'name' => 'Buket Sabun',           'desc' => 'Bunga buatan inovatif yang terbuat dari bahan sabun beraroma wangi semerbak, yang tidak hanya indah dipandang tetapi juga bisa digunakan untuk mandi.',      'min' => 100000,  'max' => 250000,  'price' => 100000,  'bs' => false],
            ['cat' => $artifis,  'name' => 'Buket Kawat Bulu',      'desc' => 'Kreasi kekinian berupa bunga-bunga lucu yang dirakit dari kawat bulu (pipe cleaner) berwarna-warni cerah yang sangat memanjakan mata.',                     'min' => 45000,   'max' => 150000,  'price' => 45000,   'bs' => false],
            // Lainnya
            ['cat' => $lainnya,  'name' => 'Buket Foto',            'desc' => 'Rangkaian buket penuh makna yang dihiasi dengan jepitan foto-foto kenangan manis bersama orang terkasih untuk bernostalgia bersama.',                       'min' => 60000,   'max' => 150000,  'price' => 60000,   'bs' => false],
        ];

        foreach ($buketProducts as $i => $p) {
            Product::create([
                'category_id'    => $p['cat']->id,
                'name'           => $p['name'],
                'slug'           => Str::slug($p['name']) . '-b' . ($i + 1),
                'description'    => $p['desc'],
                'material'       => $p['cat']->name,
                'recommendation' => $p['cat']->name,
                'price_min'      => $p['min'],
                'price_max'      => $p['max'],
                'price'          => $p['price'],
                'stock'          => rand(3, 20),
                'is_bestseller'  => $p['bs'],
            ]);
        }
    }
}
