<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
    [
        'nama_kategori' => 'Teknologi',
        'deskripsi' => 'Kategori buku tentang teknologi'
    ],
    [
        'nama_kategori' => 'Sains',
        'deskripsi' => 'Kategori buku tentang sains'
    ],
]);

    }
}
