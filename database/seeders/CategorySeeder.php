<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Koleksi Hijab',   'slug' => 'koleksi-hijab',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bunga Segar',     'slug' => 'bunga-segar',     'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kering & Awetan', 'slug' => 'kering-awetan',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kreatif',         'slug' => 'kreatif',         'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kuliner',         'slug' => 'kuliner',         'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lifestyle',       'slug' => 'lifestyle',       'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Artifisial',      'slug' => 'artifisial',      'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lainnya',         'slug' => 'lainnya',         'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
