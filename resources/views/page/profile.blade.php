@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">

        {{-- Judul + Foto --}}
        <div class="card-body text-center border-bottom">
            <h1 class="fw-bold">Profile Mahasiswa</h1>
            <img src="{{ asset('images/profile.jpg') }}"
                 alt="Profile Image"
                 class="rounded-circle mt-3"
                 style="width: 150px; height: 150px; object-fit: cover;">
        </div>

        {{-- Data Mahasiswa --}}
        <div class="card-body text-center">
            <h3 class="mb-3">Data Mahasiswa</h3>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Nama:</strong> Reza Novyan Aditya</li>
                <li class="list-group-item"><strong>NIM:</strong> 221011700494</li>
                <li class="list-group-item"><strong>Program Studi:</strong> Sistem Informasi</li>
                <li class="list-group-item"><strong>Kampus:</strong> Universitas Pamulang</li>
                <li class="list-group-item"><strong>Email:</strong> rezaaditya@example.com</li>
                <li class="list-group-item"><strong>Status:</strong> Aktif</li>
            </ul>
        </div>

    </div>
</div>
@endsection