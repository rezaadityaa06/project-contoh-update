@extends('layouts.app')

@section('title', 'Portofolio Project')

@section('content')
<div class="container my-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Portofolio Project</h1>
        <p class="text-muted">Daftar project mahasiswa Universitas Pamulang</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($projects as $project)
        <div class="col">
            <div class="card h-100 shadow-sm">

                <img src="{{ asset('images/images/' . $project->image) }}"
                     class="card-img-top"
                     alt="{{ $project->title }}"
                     style="height: 200px; object-fit: cover;">

                <div class="card-body">
                    <span class="badge bg-success mb-2">{{ str_replace('_', ' ', $project->status) }}</span>
                    <h5 class="card-title">{{ $project->title }}</h5>
                    <p class="card-text text-muted">
                        {{ \Illuminate\Support\Str::limit($project->description, 80) }}
                    </p>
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
        <div class="col-12 text-center text-muted">
            Belum ada project.
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection