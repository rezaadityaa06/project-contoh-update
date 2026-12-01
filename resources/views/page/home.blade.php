@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container mt-5">
    <div class="row">
        <!-- Anda bisa mengubah col-md-8 menjadi col-md-12 jika ingin box-nya selebar layar -->
        <div class="col-md-8">

            <!-- Ini adalah bagian Box (Card) yang membungkus teks -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="mb-3">Selamat Datang</h2>
                    <p class="mb-4">website profile mahasiswa universitas pamulang</p>

                    <!-- Tombol diubah menjadi btn-success agar berwarna hijau -->
                    <a href="{{ url('/profile') }}" class="btn btn-success">Lihat Profile</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection