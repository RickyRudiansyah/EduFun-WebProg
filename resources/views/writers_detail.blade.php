@extends('layouts.master')

@section('content')
<div class="d-flex align-items-center mb-5">
    <img src="{{ asset($writer->image) }}" class="rounded-circle shadow me-4" style="width: 80px; height: 80px; object-fit: cover;" alt="{{ $writer->name }}">
    <div>
        <h4 class="fw-bold mb-1">{{ $writer->name }}</h4>
        <p class="text-muted mb-0">{{ $writer->specialty }}</p>
    </div>
</div>

<div class="row">
    <div class="col-12">
        @forelse($articles as $art)
        <div class="card mb-4 border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ asset($art->image) }}" class="img-fluid rounded-start h-100 w-100" style="object-fit: cover;" alt="{{ $art->title }}">
                </div>
                <div class="col-md-8">
                    <div class="card-body py-4">
                        <h3 class="card-title fw-bold">{{ $art->title }}</h3>
                        <p class="text-muted small mb-3">
                            {{ $art->post_date->format('d M Y') }} | by: {{ $writer->name }}
                        </p>
                        <p class="card-text">{{ Str::limit($art->content, 150) }}...</p>
                         <div class="text-end">
                             <a href="{{ route('article.detail', $art->slug) }}" class="btn btn-dark rounded-pill px-4">read more...</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="alert alert-warning">Penulis ini belum menulis artikel apapun.</div>
        @endforelse
    </div>
</div>
@endsection
