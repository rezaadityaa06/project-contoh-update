<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nama'   => 'Ahmad Raihan Zen Fikri',
            'nim'    => '2501101701281',
            'prodi'  => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email'  => 'raihanzen4@gmail.com',
            'status' => 'Aktif',
        ];

        // arahkan ke view resources/views/mahasiswa/profile.blade.php
        return view('mahasiswa.profile', compact('mahasiswa'));
    }
}
