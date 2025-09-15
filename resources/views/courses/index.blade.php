@extends('layouts.app')

@section('title', 'Kursus AI - Program Belajar Kecerdasan Buatan')

@section('content')
<style>
    /* Hero Section */
    .courses-hero {
        position: relative;
        height: 350px;
        background: url('https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80')
                    center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-top: 56px; /* Height navbar */
    }
    
    .courses-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
    }
    
    .courses-hero .hero-content {
        position: relative;
        z-index: 1;
        text-align: center;
        animation: fadeUp 1s ease forwards;
    }
    
    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(40px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    /* Courses Page */
    .courses-page {
        background: linear-gradient(135deg, 
            rgba(99, 102, 241, 0.03) 0%, 
            rgba(139, 92, 246, 0.03) 50%, 
            rgba(249, 248, 250, 0.8) 100%);
        padding: 3rem 0;
        position: relative;
        overflow: hidden;
    }
    
    /* Course Cards */
    .course-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        margin-bottom: 30px;
        background: white;
    }
    
    .course-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    
    .course-image {
        height: 220px;
        object-fit: cover;
        transition: transform 0.6s ease;
        width: 100%;
    }
    
    .course-card:hover .course-image {
        transform: scale(1.05);
    }
    
    .card-title {
        font-size: 1.4rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 15px;
    }
    
    .card-text {
        color: #6c757d;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }
    
    .price-section {
        margin-bottom: 15px;
    }
    
    .price-section .h4 {
        font-weight: 700;
        color: var(--primary);
    }
    
    .text-decoration-line-through {
        color: #6c757d !important;
    }
    
    .btn-primary {
        background: linear-gradient(to right, var(--primary), var(--secondary));
        border: none;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(78, 84, 200, 0.4);
    }
    
    /* Rating */
    .rating {
        margin-bottom: 15px;
    }
    
    .rating .fas.fa-star {
        color: #ffc107;
    }
    
    .rating .fas.fa-star-half-alt {
        color: #ffc107;
    }
    
    .rating .far.fa-star {
        color: #ddd;
    }
    
    /* Badges */
    .badge {
        font-size: 0.8rem;
        padding: 6px 12px;
        border-radius: 30px;
    }
    
    .badge.bg-primary {
        background: linear-gradient(to right, var(--primary), var(--secondary)) !important;
    }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #2c3e50 0%, #4a5568 100%);
        padding: 80px 0;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .display-6 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .btn-outline-primary {
        color: white;
        border-color: white;
        border-radius: 50px;
        padding: 12px 35px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255, 255, 255, 0.2);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .courses-hero {
            height: 300px;
        }
        
        .courses-hero .display-4 {
            font-size: 2.2rem;
        }
        
        .display-6 {
            font-size: 2rem;
        }
        
        .course-image {
            height: 200px;
        }
    }
</style>

<!-- Hero Section -->
<div class="courses-hero">
    <div class="hero-content">
        <h1 class="display-4 fw-bold">Program Kursus AI Kami</h1>
        <p class="lead">Pilih kursus yang sesuai dengan kebutuhan dan tujuan belajar Anda</p>
    </div>
</div>

<!-- Daftar Kursus -->
<section class="courses-page">
    <div class="container">
        <div class="row">
            @if(isset($courses) && count($courses) > 0)
                @foreach($courses as $course)
                <div class="col-lg-6 mb-4">
                    <div class="card course-card h-100">
                        <div class="row g-0 h-100">
                            <div class="col-md-5">
                                <img src="{{ $course->image ?? 'https://source.unsplash.com/600x400/?ai,technology' }}" 
                                     class="course-image w-100" 
                                     alt="{{ $course->title }}"
                                     style="object-fit: cover; height: 100%;">
                            </div>
                            <div class="col-md-7">
                                <div class="card-body d-flex flex-column h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-primary">{{ $course->level }}</span>
                                        <span class="badge bg-success">{{ $course->duration }}</span>
                                    </div>
                                    
                                    <h3 class="card-title">{{ $course->title }}</h3>
                                    <p class="card-text flex-grow-1">{{ $course->description }}</p>
                                    
                                    <div class="rating mb-3">
                                        @php
                                            $rating = $course->rating ?? 0;
                                            $fullStars = floor($rating);
                                            $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                            $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
                                        @endphp
                                        
                                        @for($i = 0; $i < $fullStars; $i++)
                                            <i class="fas fa-star text-warning"></i>
                                        @endfor
                                        
                                        @if($hasHalfStar)
                                            <i class="fas fa-star-half-alt text-warning"></i>
                                        @endif
                                        
                                        @for($i = 0; $i < $emptyStars; $i++)
                                            <i class="far fa-star text-warning"></i>
                                        @endfor
                                        
                                        <span class="ms-2 text-dark fw-medium">{{ $rating }}</span>
                                    </div>
                                    
                                    <div class="mt-auto">
                                        <div class="price-section text-center mb-3">
                                            <span class="h4 fw-bold mb-0">{{ $course->price }}</span>
                                            @if(!empty($course->original_price))
                                                <span class="text-muted text-decoration-line-through ms-2">{{ $course->original_price }}</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary w-100">
                                            <i class="fas fa-info-circle me-2"></i>Detail Kursus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12 text-center py-5">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada kursus yang tersedia saat ini.
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 text-center" 
         style="background: linear-gradient(to right, #f3e8ff, #ede9fe, #ffffff);">
    <div class="container">
        <h2 class="fw-bold mb-3 display-6" 
            style="background: linear-gradient(to right, #6d28d9, #9333ea); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            Siap Memulai Perjalanan AI Anda?
        </h2>
        <p class="lead mb-4 text-secondary">
            Bergabung dengan komunitas pembelajar AI dan wujudkan karir impian Anda
        </p>
        <a href="https://wa.me/6281904104102?text=Halo%20KursusAI,%20saya%20ingin%20konsultasi%20gratis%20tentang%20kursus%20AI" 
           class="btn btn-lg px-5 text-white"
           style="background: linear-gradient(to right, #6d28d9, #9333ea); border-radius: 50px;"
           target="_blank">
            <i class="fab fa-whatsapp me-2"></i> Konsultasi Gratis
        </a>
    </div>
</section>
@endsection