<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada kategori
        $category = Category::first();
        if (!$category) {
            $category = Category::create([
                'name' => 'Berita Umum', 
                'slug' => 'berita-umum'
            ]);
        }

        $posts = [
            ['title' => 'Cara Belajar Laravel untuk Pemula', 'content' => 'Ini adalah isi konten tutorial laravel...'],
            ['title' => 'Fitur Baru di Filament PHP', 'content' => 'Filament memudahkan pembuatan admin panel...'],
            ['title' => 'Tips Koding Rapih', 'content' => 'Gunakan standard PSR-12 saat koding...'],
            ['title' => 'Sejarah Bahasa PHP', 'content' => 'PHP dibuat oleh Rasmus Lerdorf...'],
            ['title' => 'Mengenal MVC di Laravel', 'content' => 'Model View Controller adalah...'],
        ];

        foreach ($posts as $post) {
            // SOLUSI: Gunakan firstOrCreate
            // Artinya: Cari data berdasarkan 'slug'. Jika tidak ada, baru buat datanya.
            Post::firstOrCreate(
                ['slug' => Str::slug($post['title'])], // Kunci pencarian (supaya tidak duplikat)
                [
                    'title' => $post['title'],
                    'content' => $post['content'],
                    'category_id' => $category->id,
                    // 'is_published' => true, // Pastikan baris ini DIMATIKAN jika Anda memilih solusi hapus kolom sebelumnya
                ]
            );
        }
    }
}