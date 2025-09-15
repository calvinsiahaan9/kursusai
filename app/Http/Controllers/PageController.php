<?php

namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Models\Course;

class PageController extends Controller
{
    // Menampilkan detail artikel
    public function articleShow($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.show', compact('article'));
    }
    public function home()
{
    $articles = Article::latest()->paginate(6); // ambil data dari tabel articles
    return view('home', compact('articles'));
}
public function articles()
    {
        $articles = Article::all();
        return view('articles', compact('articles'));
    }
    
    public function courses()
{
    $courses = [
        [
            'id' => 1,
            'title' => 'AI Video Creator Mastery',
            'slug' => 'ai-video-creator-mastery',
            'description' => 'Kuasai pembuatan konten video dengan AI untuk YouTube, TikTok, dan platform sosial media lainnya',
                'full_description' => '<p>Kursus AI Video Creator dirancang untuk content creator, marketer, dan pebisnis yang ingin memanfaatkan kecerdasan buatan dalam pembuatan konten video. Anda akan belajar:</p>
                                    <ul>
                                        <li>Dasar-dasar AI video generation dengan RunwayML dan Pika Labs</li>
                                        <li>Teknik editing video otomatis dengan tools AI</li>
                                        <li>Pembuatan animasi dan motion graphics dengan AI</li>
                                        <li>Optimasi konten video untuk berbagai platform sosial media</li>
                                        <li>Workflow efisien untuk produksi video massal</li>
                                    </ul>
                                    <p>Setelah menyelesaikan kursus ini, Anda akan mampu menghasilkan konten video profesional 10x lebih cepat dengan kualitas yang konsisten.</p>',
                'price' => 'Rp 499.000',
                'original_price' => 'Rp 799.000',
                'rating' => 4.8,
                'duration' => '6 minggu',
                'level' => 'Pemula - Menengah',
                'platform' => 'Platform KursusAI',
                'instructor' => 'Budi Santoso, M.Sc.',
                'instructor_bio' => 'Video Content Specialist dengan 8 tahun pengalaman di industri digital marketing',
                'image' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                'what_you_will_learn' => [
                    'Membuat video AI dari teks (text-to-video)',
                    'Editing video otomatis dengan AI tools',
                    'Teknik optimasi untuk algoritma platform',
                    'Monetisasi konten video AI',
                    'Workflow produksi yang efisien'
                ],
                'features' => [
                    'Akses seumur hidup',
                    'Sertifikat penyelesaian',
                    'Group discussion private',
                    'Project-based learning',
                    'Dukungan mentor 24/7'
                ]
            ],
            [
                'id' => 2,
                'title' => 'AI Content Writing Pro',
                'slug' => 'ai-content-writing-pro',
                'description' => 'Tingkatkan kualitas konten tulisan Anda dengan bantuan AI untuk blog, sosial media, dan copywriting',
                'full_description' => '<p>Kursus AI Content Writing mengajarkan strategi penulisan konten yang dioptimalkan dengan kecerdasan buatan. Materi mencakup:</p>
                                    <ul>
                                        <li>Fundamental AI writing tools (GPT, Claude, dll)</li>
                                        <li>Teknik penulisan SEO-friendly content</li>
                                        <li>Copywriting untuk conversion rate optimization</li>
                                        <li>Content strategy untuk berbagai platform</li>
                                        <li>Ethical AI writing dan plagiarism avoidance</li>
                                    </ul>
                                    <p>Kursus ini cocok untuk content writer, copywriter, digital marketer, dan pebisnis yang ingin scaling content production.</p>',
                'price' => 'Rp 399.000',
                'original_price' => 'Rp 699.000',
                'rating' => 4.7,
                'duration' => '8 minggu',
                'level' => 'Semua Level',
                'platform' => 'Platform KursusAI',
                'instructor' => 'Siti Rahayu, S.Kom.',
                'instructor_bio' => 'Content Strategist dengan spesialisasi AI-powered writing',
                'image' => 'https://images.unsplash.com/photo-1589652717521-10c0d092dea9?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                'what_you_will_learn' => [
                    'Prompt engineering untuk writing',
                    'SEO content optimization',
                    'Copywriting framework dengan AI',
                    'Content repurposing strategies',
                    'Brand voice consistency'
                ],
                'features' => [
                    'Akses seumur hidup',
                    'Template library',
                    'Writing exercises',
                    'Portfolio review',
                    'Community access'
                ]
            ],
            [
                'id' => 3,
                'title' => 'AI Business Strategy',
                'slug' => 'ai-business-strategy',
                'description' => 'Implementasi AI untuk analisis bisnis, prediksi pasar, dan pengambilan keputusan strategis',
                'full_description' => '<p>Kursus AI Business Strategy dirancang untuk entrepreneur, business analyst, dan decision maker yang ingin memanfaatkan AI dalam operasi bisnis. Anda akan mempelajari:</p>
                                    <ul>
                                        <li>AI untuk market research dan competitive analysis</li>
                                        <li>Predictive analytics untuk business forecasting</li>
                                        <li>Automation proses bisnis dengan AI</li>
                                        <li>Data-driven decision making</li>
                                        <li>ROI measurement untuk AI implementation</li>
                                    </ul>
                                    <p>Setelah kursus, Anda akan mampu mengidentifikasi peluang AI implementation dalam bisnis dan mengukur impact-nya.</p>',
                'price' => 'Rp 599.000',
                'original_price' => 'Rp 899.000',
                'rating' => 4.9,
                'duration' => '10 minggu',
                'level' => 'Menengah - Mahir',
                'platform' => 'Platform KursusAI',
                'instructor' => 'Dr. Ahmad Fauzi, Ph.D.',
                'instructor_bio' => 'Business AI Consultant dengan pengalaman di Fortune 500 companies',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                'what_you_will_learn' => [
                    'Market analysis dengan AI tools',
                    'Predictive modeling untuk bisnis',
                    'AI implementation framework',
                    'Cost-benefit analysis',
                    'Change management untuk AI adoption'
                ],
                'features' => [
                    'Case studies dari perusahaan nyata',
                    'Business template kits',
                    '1-on-1 consulting session',
                      'Strategic planning workshop',
                    'Lifetime community access'
                ]
            ],
            [
                'id' => 4,
                'title' => 'AI untuk Pendidikan',
                'slug' => 'ai-untuk-pendidikan',
                'description' => 'Transformasi metode pengajaran dengan adaptive learning dan AI-powered education tools',
                'full_description' => '<p>Kursus AI untuk Pendidikan mempersiapkan educator, instructional designer, dan education professional untuk revolusi digital dalam pendidikan. Materi meliputi:</p>
                                    <ul>
                                        <li>Adaptive learning systems</li>
                                        <li>AI-powered assessment tools</li>
                                        <li>Personalized learning path creation</li>
                                        <li>Educational data analytics</li>
                                        <li>Ethical considerations dalam AI education</li>
                                    </ul>
                                    <p>Kursus ini akan membekali Anda dengan skills untuk menciptakan pengalaman belajar yang personalized dan efektif dengan bantuan AI.</p>',
                'price' => 'Rp 449.000',
                'original_price' => 'Rp 749.000',
                'rating' => 4.6,
                'duration' => '7 minggu',
                'level' => 'Semua Level',
                'platform' => 'Platform KursusAI',
                'instructor' => 'Prof. Dian Sastrowardoyo, M.Ed.',
                'instructor_bio' => 'Education Technology Specialist dengan fokus pada AI implementation',
                'image' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                'what_you_will_learn' => [
                    'Membangun adaptive learning system',
                    'AI-powered assessment techniques',
                    'Learning analytics interpretation',
                    'Educational content personalization',
                    'Implementation strategy untuk institutions'
                ],
                'features' => [
                    'Lesson plan templates',
                    'EdTech tool access',
                    'Student assessment kits',
                    'Implementation guide',
                    'Educator community'
                ]
            ]
        ];

        return view('courses.index', compact('courses'));
    }
    
    public function courseShow($slug)
    {
        $courses = [
            'ai-video-creator-mastery' => [
                // ... data kursus video creator ...
            ],
            'ai-content-writing-pro' => [
                // ... data kursus content writing ...
            ],
            'ai-business-strategy' => [
                // ... data kursus business strategy ...
            ],
            'ai-untuk-pendidikan' => [
                // ... data kursus pendidikan ...
            ]
        ];

        $course = $courses[$slug] ?? abort(404);

        return view('courses.show', compact('course'));
    }
}