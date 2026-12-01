@csrf

<div class="mb-3">
    <label for="title" class="form-label">Judul</label>
    <input type="text" name="title" id="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $project->title ?? '') }}">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea name="description" id="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="teknologi" class="form-label">Teknologi</label>
    <input type="text" name="teknologi" id="teknologi"
           class="form-control @error('teknologi') is-invalid @enderror"
           value="{{ old('teknologi', $project->teknologi ?? '') }}"
           placeholder="Contoh: Laravel & Bootstrap">
    @error('teknologi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="mahasiswa" class="form-label">Mahasiswa</label>
    <input type="text" name="mahasiswa" id="mahasiswa"
           class="form-control @error('mahasiswa') is-invalid @enderror"
           value="{{ old('mahasiswa', $project->mahasiswa ?? '') }}"
           placeholder="Nama mahasiswa pembuat project">
    @error('mahasiswa')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    @php $statusValue = old('status', $project->status ?? ''); @endphp
    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
        <option value="">-- Pilih Status --</option>
        <option value="Selesai" {{ $statusValue == 'Selesai' ? 'selected' : '' }}>Selesai</option>
        <option value="Dalam Pengerjaan" {{ $statusValue == 'Dalam Pengerjaan' ? 'selected' : '' }}>Dalam Pengerjaan</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Gambar</label>
    @if (!empty($project->image))
        <div class="mb-2">
            <img src="{{ asset('images/' . $project->image) }}" alt="Gambar Project"
                 class="img-thumbnail" style="width: 150px; height: 90px; object-fit: cover;">
            <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
        </div>
    @endif
    <input type="file" name="image" id="image"
           class="form-control @error('image') is-invalid @enderror" accept="image/*">
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>