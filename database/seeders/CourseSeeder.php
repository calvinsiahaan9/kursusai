<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run()
    {
        Course::create([
            'title' => 'AI Video Creator',
            'slug' => 'ai-video-creator',
            'description' => 'Editing & pembuatan video otomatis dengan tools seperti Runway dan Pika Labs.',
            'full_description' => '<p>Pelajari teknik pembuatan konten video menggunakan AI untuk YouTube, TikTok, dan platform digital lainnya.</p>',
            'price' => 'Rp 499.000',
            'original_price' => 'Rp 799.000',
            'rating' => 4.8,
            'duration' => '6 minggu',
            'level' => 'Pemula - Menengah',
            'platform' => 'Platform KursusAI',
            'instructor' => 'Budi Santoso, M.Sc.',
            'instructor_bio' => 'Video Content Specialist dengan 8 tahun pengalaman',
            'image' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'what_you_will_learn' => json_encode([
                'Membuat video AI dari teks',
                'Editing otomatis dengan Runway & Pika Labs',
                'Optimasi konten untuk algoritma platform',
                'Monetisasi video berbasis AI'
            ]),
            'features' => json_encode([
                'Akses seumur hidup',
                'Sertifikat penyelesaian',
                'Project-based learning',
                'Dukungan mentor 24/7'
            ])
        ]);

        Course::create([
            'title' => 'AI Content Writing',
            'slug' => 'ai-content-writing',
            'description' => 'Strategi copywriting, SEO article, dan blog dengan AI.',
            'full_description' => '<p>Kuasai teknik penulisan konten yang optimal untuk digital marketing menggunakan AI tools seperti ChatGPT dan Jasper.</p>',
            'price' => 'Rp 399.000',
            'original_price' => 'Rp 699.000',
            'rating' => 4.7,
            'duration' => '5 minggu',
            'level' => 'Pemula',
            'platform' => 'Platform KursusAI',
            'instructor' => 'Siti Rahmawati, S.Ds.',
            'instructor_bio' => 'Content strategist dengan pengalaman 6 tahun di industri digital marketing',
            'image' => 'https://images.unsplash.com/photo-1557838923-2985c318be48?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'what_you_will_learn' => json_encode([
                'Membuat artikel SEO dengan AI',
                'Teknik copywriting untuk iklan',
                'Membangun blog otomatis',
                'Strategi distribusi konten'
            ]),
            'features' => json_encode([
                'Akses seumur hidup',
                'Sertifikat penyelesaian',
                'Template konten siap pakai',
                'Dukungan komunitas'
            ])
        ]);

        Course::create([
            'title' => 'AI Business Strategy',
            'slug' => 'ai-business-strategy',
            'description' => 'Menggunakan AI untuk analisis pasar, riset kompetitor, dan prediksi tren.',
            'full_description' => '<p>Tingkatkan pengambilan keputusan bisnis dengan memanfaatkan analitik dan automation berbasis AI.</p>',
            'price' => 'Rp 599.000',
            'original_price' => 'Rp 999.000',
            'rating' => 4.9,
            'duration' => '7 minggu',
            'level' => 'Menengah',
            'platform' => 'Platform KursusAI',
            'instructor' => 'Andi Pratama, MBA',
            'instructor_bio' => 'Business strategist dengan fokus pada teknologi AI',
            'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'what_you_will_learn' => json_encode([
                'Analisis pasar berbasis AI',
                'Riset kompetitor otomatis',
                'Prediksi tren bisnis',
                'Pengambilan keputusan dengan data AI'
            ]),
            'features' => json_encode([
                'Akses seumur hidup',
                'Sertifikat penyelesaian',
                'Case study nyata',
                'Mentoring profesional'
            ])
        ]);

        Course::create([
            'title' => 'AI untuk Pendidikan',
            'slug' => 'ai-untuk-pendidikan',
            'description' => 'Adaptive learning, personal tutor AI, analisis performa siswa.',
            'full_description' => '<p>Transformasi pendidikan dengan teknologi kecerdasan buatan untuk guru, siswa, dan institusi pendidikan.</p>',
            'price' => 'Rp 449.000',
            'original_price' => 'Rp 799.000',
            'rating' => 4.6,
            'duration' => '6 minggu',
            'level' => 'Pemula - Menengah',
            'platform' => 'Platform KursusAI',
            'instructor' => 'Yusuf Hidayat, S.Kom.',
            'instructor_bio' => 'Pakar EdTech dengan 10 tahun pengalaman',
            'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'what_you_will_learn' => json_encode([
                'Membangun sistem adaptive learning',
                'Menggunakan AI sebagai personal tutor',
                'Analisis performa siswa dengan AI',
                'Inovasi AI dalam pendidikan'
            ]),
            'features' => json_encode([
                'Akses seumur hidup',
                'Sertifikat penyelesaian',
                'Project-based learning',
                'Dukungan komunitas pendidik'
            ])
        ]);
    }
}
