@extends('layouts.master')

@section('content')
<h2 class="mb-4 fw-bold">Popular Articles</h2>
<hr class="mb-5">

<div class="row">
    <div class="col-12">
        @foreach($articles as $art)
        <div class="card mb-4 border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
            <div class="row g-0">
                <div class="col-md-4">
                     <img src="{{ asset($art->image) }}" class="img-fluid rounded-start h-100 w-100" style="object-fit: cover;" alt="{{ $art->title }}">
                </div>
                <div class="col-md-8">
                    <div class="card-body py-4">
                        <h3 class="card-title fw-bold">{{ $art->title }}</h3>
                        <p class="text-muted small mb-3">
                             {{ $art->post_date->format('d M Y') }} | by: <a href="{{ route('writer.detail', $art->writer->slug) }}" class="text-decoration-none fw-bold text-dark">{{ $art->writer->name }}</a>
                        </p>
                        <p class="card-text">{{ Str::limit($art->content, 150) }}...</p>
                         <div class="text-end">
                             <a href="{{ route('article.detail', $art->slug) }}" class="btn btn-dark rounded-pill px-4">read more...</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $articles->links('pagination::bootstrap-5') }}
</div>
@endsection
