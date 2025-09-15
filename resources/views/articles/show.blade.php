@extends('layouts.app')

@section('content')
<div class="container mt-5 pt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-4">{{ $article->title }}</h3>

            {{-- Tampilkan gambar artikel jika ada --}}
            @if ($article->image)
                <div class="text-center mb-4">
                    <img src="{{ asset('images/' . $article->image) }}" 
                         alt="{{ $article->title }}" 
                         class="img-fluid rounded shadow-sm" 
                         style="max-height: 400px; object-fit: cover;">
                </div>
            @endif

            {{-- Tampilkan konten dengan format paragraf --}}
            <div class="article-content" style="line-height: 1.8; text-align: justify;">
                {!! nl2br(e($article->content)) !!}
            </div>

            <div class="mt-4">
                <a href="{{ route('home') }}#articles" class="btn btn-secondary">← Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection