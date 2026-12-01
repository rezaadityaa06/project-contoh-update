@extends('layouts.app')

@section('title', 'About')

@section('content')
<!-- Penambahan class container agar konten rata dengan navbar -->
<div class="container mt-5">
    <div class="row">
        <!-- Opsional: Menggunakan card agar tampilannya berbentuk box seperti halaman home -->
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="mb-3">Tentang Aplikasi</h2>
                    <p class="mb-0">Aplikasi ini adalah media belajar praktikum matakuliah Rekayasa Web.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection