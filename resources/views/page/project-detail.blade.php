@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="container my-5" style="max-width: 800px;">
    <div class="card shadow-sm">

        <img src="{{ asset('images/images/' . $project->image) }}"
             class="card-img-top"
             alt="{{ $project->title }}"
             style="max-height: 400px; object-fit: cover;">

        <div class="card-body">
            <span class="badge bg-success mb-2">{{ str_replace('_', ' ', $project->status) }}</span>
            <h2 class="fw-bold">{{ $project->title }}</h2>
            <p>{{ $project->description }}</p>
            <p class="text-muted"><strong>Teknologi:</strong> {{ $project->teknologi }}</p>
            <a href="{{ route('projects.index') }}" class="btn btn-outline-primary">← Kembali</a>
        </div>

    </div>
</div>
@endsection