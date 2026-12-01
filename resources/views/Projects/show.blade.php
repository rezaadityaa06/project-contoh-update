@extends('layouts.app')

@section('title', 'Project Detail - ' . $project->title)

@section('content')
<div class="container mt-5">

    {{-- Tombol kembali --}}
    <div class="mb-4">
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">&larr; Kembali</a>
    </div>

    <div class="row justify-content-center g-4">

        {{-- Gambar project --}}
        <div class="col-md-7">
            <div class="card h-100 shadow-sm border-0 overflow-hidden">
                <img src="{{ asset('images/' . $project->image) }}"
                    alt="{{ $project->title }}"
                    class="img-fluid w-100 h-100"
                    style="min-height: 300px; object-fit: cover;">
            </div>
        </div>

        {{-- Detail project --}}
        <div class="col-md-5">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-3">
                    <h5 class="mb-0">Detail Project</h5>
                </div>

                <div class="card-body">
                    <span class="badge {{ $project->status === 'Selesai' ? 'bg-success' : 'bg-warning' }}">
                        {{ $project->status }}
                    </span>
                    <h4 class="card-title mt-2">{{ $project->title }}</h4>
                    <p class="card-text">{{ $project->description }}</p>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                    <small class="text-muted">Tech: {{ $project->teknologi }}</small>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection