@extends('layouts.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <h2 class="fw-bold mb-3">{{ $category->name ?? $article->category->name }}</h2>

        <img src="{{ asset($article->image) }}" class="img-fluid rounded mb-4 w-100" style="object-fit: cover; max-height: 500px;" alt="{{ $article->title }}">

        <p class="text-muted">
            {{ $article->post_date->format('d F Y') }} | by: <span class="fw-bold">{{ $article->writer->name }}</span>
        </p>

        <div class="article-content lh-lg">
             {!! nl2br(e($article->content)) !!}
        </div>
    </div>
</div>
@endsection
