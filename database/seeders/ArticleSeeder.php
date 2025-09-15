<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article::create([
            'title' => 'AI Mengubah Dunia Pendidikan',
            'content' => 'Teknologi kecerdasan buatan (AI) kini mulai banyak dipakai di sektor pendidikan untuk meningkatkan kualitas belajar siswa.',
        ]);

        Article::create([
            'title' => 'Tren AI di Tahun 2025',
            'content' => 'AI diprediksi akan semakin berkembang, terutama dalam bidang kesehatan, finansial, dan bisnis digital.',
        ]);

        Article::create([
            'title' => 'Tips Belajar AI untuk Pemula',
            'content' => 'Mulailah dengan dasar-dasar Python, lalu pelajari library populer seperti TensorFlow dan PyTorch.',
        ]);
    }
}
