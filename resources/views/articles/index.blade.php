@extends('layouts.app')

@section('content')
<div class="container mt-5 pt-5">
    <h2 class="mb-4 text-center">Daftar Artikel</h2>
    <div class="row">
        @foreach($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text text-muted">
                            {{ Str::limit($article->content, 100) }}
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('articles.show', $article->id) }}" class="btn btn-primary btn-sm">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
