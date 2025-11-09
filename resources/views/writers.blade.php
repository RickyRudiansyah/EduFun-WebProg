@extends('layouts.master')

@section('content')
<h2 class="mb-5 fw-bold">Our Writers:</h2>

<div class="row justify-content-center text-center">
    @foreach($writers as $writer)
    <div class="col-md-4 mb-5">
        <div class="d-flex flex-column align-items-center">
            <a href="{{ route('writer.detail', $writer->slug) }}">
                <img src="{{ asset($writer->image) }}" class="rounded-circle shadow mb-4" style="width: 150px; height: 150px; object-fit: cover;" alt="{{ $writer->name }}">
            </a>
            <h5 class="fw-bold">{{ $writer->name }}</h5>
            <p class="text-muted">{{ $writer->specialty }}</p>
        </div>
    </div>
    @endforeach
</div>
@endsection
