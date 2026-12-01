@extends('admin.template')
@section('title', 'Halaman Project')
@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center card-header mb-3">
                    <h5 class="card-title mb-0">Data Project</h5>
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Tambah Data</a>
                </div>

                {{-- Pesan sukses --}}
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                {{-- Search --}}
                <form action="{{ route('admin.projects.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="q" value="{{ request('q') }}"
                            class="form-control"
                            placeholder="Cari judul, deskripsi, teknologi, atau status...">
                        <button class="btn btn-outline-primary" type="submit">Cari</button>
                        @if (request('q'))
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="tb_project">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Teknologi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($projects as $index => $project)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($project->image)
                                    <img src="{{ asset('images/' . $project->image) }}" alt="Gambar Project"
                                        class="img-thumbnail" style="width: 80px; height: 50px; object-fit: cover;">
                                    @else
                                    -
                                    @endif
                                </td>
                                <td>{{ $project->title }}</td>
                                <td>{{ $project->description }}</td>
                                <td>{{ $project->teknologi }}</td>
                                <td>{{ $project->status }}</td>
                                <td class="text-nowrap">
                                    {{-- Tambahan: Export PDF per project --}}
                                    <a href="{{ route('admin.projects.pdfSingle', $project->id) }}"
                                        class="btn btn-info btn-sm"
                                        target="_blank">Export PDF</a>

                                    <a href="{{ route('admin.projects.edit', $project->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection