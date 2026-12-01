@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2>Portofolio Project</h2>
        <p class="text-muted">Daftar project mahasiswa Universitas Pamulang</p>
    </div>

    <div class="row justify-content-center g-4">
        @forelse ($projects as $project)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ asset('images/' . $project->image) }}"
                    alt="{{ $project->title }}"
                    class="card-img-top"
                    style="height: 200px; object-fit: cover;">

                <div class="card-body">
                    <span class="badge {{ $project->status === 'Selesai' ? 'bg-success' : 'bg-warning' }}">
                        {{ $project->status }}
                    </span>
                    <h5 class="card-title mt-2">{{ $project->title }}</h5>
                    <p class="card-text">{{ Str::limit($project->description, 50) }}</p>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                    <small class="text-muted d-block mb-2">Tech: {{ $project->teknologi }}</small>
                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-primary w-100">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-muted">Belum ada project.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection