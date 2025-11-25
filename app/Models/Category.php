<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    
    use HasFactory; // Gunakan trait ini jika Anda ingin menggunakan factory untuk seeding/testing

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'image',
        'is_visible'
        // Tambahkan kolom lain dari tabel 'categories' yang boleh diisi
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}

