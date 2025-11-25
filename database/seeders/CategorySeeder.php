<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Web Development', 'Desain Grafis', 'Tutorial Laravel', 'Berita Terkini', 'Tips & Trik'];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat), // Otomatis membuat slug (misal: Web Development -> web-development)
            ]);
        }
    }
}