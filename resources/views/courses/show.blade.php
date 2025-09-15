@extends('layouts.app')

@section('title', $course->title)

@section('content')
<style>
.course-hero {
    position: relative;
    height: 350px;
    background: url('https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') 
                center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}
.course-hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
}
.course-hero .hero-content {
    position: relative;
    z-index: 1;
    text-align: center;
    animation: fadeUp 1s ease forwards;
}

@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(40px); }
    100% { opacity: 1; transform: translateY(0); }
}

.course-detail {
    margin-top: -80px;
    position: relative;
    z-index: 2;
}
.course-card {
    animation: fadeUp 1s ease forwards;
}
.rating i {
    color: #fbbf24;
}
</style>

<!-- Hero Section -->
<div class="course-hero">
    <div class="hero-content">
        <h1 class="display-4 fw-bold">{{ $course->title }}</h1>
        <p class="lead">Level: {{ $course->level }} | Durasi: {{ $course->duration }}</p>
    </div>
</div>

<!-- Course Detail -->
<div class="container course-detail">
    <div class="card shadow-lg rounded-4 border-0 p-4 course-card">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <img src="{{ $course->image ?? 'https://source.unsplash.com/600x400/?ai,technology' }}"
                     alt="{{ $course->title }}"
                     class="img-fluid rounded-4 shadow-sm">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">{{ $course->title }}</h2>
                <p class="text-muted fs-5 mb-4">{{ $course->description }}</p>
                
                <div class="mb-3">
                    <strong>Level:</strong> {{ $course->level }} <br>
                    <strong>Durasi:</strong> {{ $course->duration }}
                </div>

                <div class="rating mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($course->rating))
                            <i class="fas fa-star"></i>
                        @elseif($i - 0.5 <= $course->rating)
                            <i class="fas fa-star-half-alt"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                    <span class="ms-2 fw-medium">{{ $course->rating }}</span>
                </div>

                <div class="price mb-4">
                    <span class="h3 fw-bold text-primary">{{ $course->price }}</span>
                    @if($course->original_price)
                        <span class="text-muted text-decoration-line-through ms-2">
                            {{ $course->original_price }}
                        </span>
                    @endif
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="https://wa.me/6281904104102?text=Halo%20KursusAI,%20saya%20tertarik%20dengan%20kursus%20{{ urlencode($course->title) }}"
                       class="btn btn-success btn-lg px-4"
                       target="_blank">
                        <i class="fab fa-whatsapp me-2"></i> Daftar via WhatsApp
                    </a>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                        ← Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
