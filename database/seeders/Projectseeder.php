<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['Sistem Informasi Akademik', 'Aplikasi web untuk pengelolaan data mahasiswa, jadwal kuliah, dan nilai perkuliahan.', 'Laravel & Bootstrap', 'Selesai', 'Muhammad Dzaky Ramadan'],
            ['E-Commerce SEO Optimization', 'Optimalisasi struktur heading dan indexing halaman web toko online.', 'Laravel & Bootstrap', 'Dalam Proses', 'Budi Santoso'],
            ['Aplikasi Perpustakaan Digital', 'Sistem peminjaman dan pengembalian buku dengan pencarian katalog.', 'Laravel & MySQL', 'Selesai', 'Citra Lestari'],
            ['Sistem Kasir (POS)', 'Aplikasi kasir untuk toko kecil lengkap dengan laporan penjualan harian.', 'Laravel & Bootstrap', 'Selesai', 'Dewi Anggraini'],
            ['Website Company Profile', 'Website profil perusahaan yang responsif dengan halaman produk dan kontak.', 'Laravel & Bootstrap', 'Selesai', 'Eko Prasetyo'],
            ['Aplikasi Absensi Online', 'Pencatatan kehadiran mahasiswa dan dosen secara real-time.', 'Laravel & Bootstrap', 'Dalam Proses', 'Fajar Ramadhan'],
            ['Sistem Pemesanan Tiket', 'Platform pemesanan tiket acara kampus dengan konfirmasi otomatis.', 'Laravel & MySQL', 'Dalam Proses', 'Gita Permata'],
            ['Portal Berita Kampus', 'Portal berita dan pengumuman kegiatan Universitas Pamulang.', 'Laravel & Tailwind', 'Selesai', 'Hendra Wijaya'],
            ['Aplikasi Manajemen Tugas', 'Pengelolaan tugas dan deadline kelompok mahasiswa dalam satu dashboard.', 'Laravel & Bootstrap', 'Dalam Proses', 'Indah Sari'],
            ['Sistem Donasi Online', 'Penggalangan dana kegiatan sosial dengan laporan transparan.', 'Laravel & Bootstrap', 'Selesai', 'Joko Susilo'],
        ];

        foreach ($projects as $i => [$title, $description, $teknologi, $status, $mahasiswa]) {
            Project::create([
                'title'       => $title,
                'description' => $description,
                'teknologi'   => $teknologi,
                'mahasiswa'   => $mahasiswa,
                'status'      => $status,
                'image'       => 'project' . ($i + 1) . '.jpg',
            ]);
        }
    }
}
