<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\KuisSoal;
use App\Models\Mapel;
use App\Models\Materi;
use App\Models\Pengumuman;
use App\Models\Sekolah;
use App\Models\Submission;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Sekolah::create([
            'nama_sekolah' => 'SMK Negeri 2 Kota Mojokerto',
            'npsn' => '20500000',
            'alamat' => 'Kota Mojokerto, Jawa Timur',
            'telepon' => '(0321) 000000',
            'email' => 'info@smkn2mojokerto.sch.id',
            'kepala_sekolah' => 'Iswahyudi, S.ST, M.PD',
            'motto' => 'DISIPLIN | BERPRESTASI',
            'akreditasi' => 'Terakreditasi A',
            'kompetensi_keahlian' => 'APHP, DKV, Kuliner, LPS, RPL',
            'naungan' => 'Pemerintah Provinsi Jawa Timur - Dinas Pendidikan',
            'tahun_ajaran' => '2026/2027 Ganjil',
            'notifikasi_email' => true,
            'notifikasi_sistem' => true,
            'mode_pemeliharaan' => false,
        ]);

        $admin = User::create([
            'name' => 'Budi Santoso',
            'username' => 'admin',
            'email' => 'budi@smkn2mojokerto.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
            'status' => 'Aktif',
            'nip_nis' => '198001012005011001',
        ]);

        $guru1 = User::create([
            'name' => 'Siti Rahayu, S.Pd',
            'username' => 'guru',
            'email' => 'siti.rahayu@smkn2mojokerto.sch.id',
            'password' => Hash::make('guru123'),
            'role' => 'Guru',
            'status' => 'Aktif',
            'nip_nis' => '198504122010012015',
            'mapel' => 'Pemrograman Web',
            'kelas' => 'XII RPL 2',
        ]);

        $murid1 = User::create([
            'name' => 'ODYANTORO',
            'username' => 'murid',
            'email' => 'odyantoro@siswa.smkn2mojokerto.sch.id',
            'password' => Hash::make('murid123'),
            'role' => 'Murid',
            'status' => 'Aktif',
            'nip_nis' => '2425.12.001',
            'kelas' => 'XII RPL 2',
            'jurusan' => 'Rekayasa Perangkat Lunak (RPL)',
        ]);

        $murid2 = User::create([
            'name' => 'Nadia Putri',
            'username' => 'nadia.putri',
            'email' => 'nadia@siswa.smkn2mojokerto.sch.id',
            'password' => Hash::make('12345678'),
            'role' => 'Murid',
            'status' => 'Nonaktif',
            'nip_nis' => '2425.12.002',
            'kelas' => 'XII RPL 2',
            'jurusan' => 'Rekayasa Perangkat Lunak (RPL)',
        ]);

        $murid3 = User::create([
            'name' => 'Rizky Pratama',
            'username' => 'rizky.pratama',
            'email' => 'rizky@siswa.smkn2mojokerto.sch.id',
            'password' => Hash::make('12345678'),
            'role' => 'Murid',
            'status' => 'Aktif',
            'nip_nis' => '2425.12.003',
            'kelas' => 'XII RPL 2',
            'jurusan' => 'Rekayasa Perangkat Lunak (RPL)',
        ]);

        $murid4 = User::create([
            'name' => 'Alya Rahmawati',
            'username' => 'alya.rahmawati',
            'email' => 'alya@siswa.smkn2mojokerto.sch.id',
            'password' => Hash::make('12345678'),
            'role' => 'Murid',
            'status' => 'Aktif',
            'nip_nis' => '2425.11.004',
            'kelas' => 'XI DKV 1',
            'jurusan' => 'Desain Komunikasi Visual (DKV)',
        ]);

        $guru2 = User::create([
            'name' => 'Hendra Wijaya, S.Kom',
            'username' => 'hendra.wijaya',
            'email' => 'hendra.wijaya@smkn2mojokerto.sch.id',
            'password' => Hash::make('12345678'),
            'role' => 'Guru',
            'status' => 'Aktif',
            'nip_nis' => '198809152014021003',
            'mapel' => 'Basis Data',
            'kelas' => 'XII RPL 2',
        ]);

        $guru3 = User::create([
            'name' => 'Dewi Lestari, M.Pd',
            'username' => 'dewi.lestari',
            'email' => 'dewi.lestari@smkn2mojokerto.sch.id',
            'password' => Hash::make('12345678'),
            'role' => 'Guru',
            'status' => 'Cuti',
            'nip_nis' => '199002202015032007',
            'mapel' => 'Informatika',
            'kelas' => 'XII RPL 2',
        ]);

        $kelasList = [
            ['nama_kelas' => 'XII RPL 2', 'wali_kelas' => 'Siti Rahayu, S.Pd', 'jurusan' => 'Rekayasa Perangkat Lunak (RPL)', 'jumlah_murid' => 36, 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'XII RPL 1', 'wali_kelas' => 'Hendra Wijaya, S.Kom', 'jurusan' => 'Rekayasa Perangkat Lunak (RPL)', 'jumlah_murid' => 35, 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'XI RPL 1', 'wali_kelas' => 'Dewi Lestari, M.Pd', 'jurusan' => 'Rekayasa Perangkat Lunak (RPL)', 'jumlah_murid' => 36, 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'XI DKV 1', 'wali_kelas' => 'Siti Rahayu, S.Pd', 'jurusan' => 'Desain Komunikasi Visual (DKV)', 'jumlah_murid' => 34, 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'XI APHP 1', 'wali_kelas' => 'Hendra Wijaya, S.Kom', 'jurusan' => 'Agribisnis Pengolahan Hasil Pertanian (APHP)', 'jumlah_murid' => 32, 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'X KULINER 1', 'wali_kelas' => 'Dewi Lestari, M.Pd', 'jurusan' => 'Kuliner', 'jumlah_murid' => 35, 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'X LPS 1', 'wali_kelas' => 'Siti Rahayu, S.Pd', 'jurusan' => 'Layanan Perbankan Syariah (LPS)', 'jumlah_murid' => 33, 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'X RPL 1', 'wali_kelas' => 'Hendra Wijaya, S.Kom', 'jurusan' => 'Rekayasa Perangkat Lunak (RPL)', 'jumlah_murid' => 36, 'tahun_ajaran' => '2026/2027'],
        ];
        foreach ($kelasList as $k) {
            Kelas::create($k);
        }

        $mapelList = [
            ['kode' => 'RPL-01', 'nama_mapel' => 'Pemrograman Web', 'kelompok' => 'Kejuruan', 'guru_pengampu' => 'Siti Rahayu, S.Pd'],
            ['kode' => 'RPL-02', 'nama_mapel' => 'Basis Data', 'kelompok' => 'Kejuruan', 'guru_pengampu' => 'Hendra Wijaya, S.Kom'],
            ['kode' => 'TKJ-01', 'nama_mapel' => 'Jaringan Dasar', 'kelompok' => 'Kejuruan', 'guru_pengampu' => 'Hendra Wijaya, S.Kom'],
            ['kode' => 'UM-01', 'nama_mapel' => 'Informatika', 'kelompok' => 'Umum', 'guru_pengampu' => 'Dewi Lestari, M.Pd'],
            ['kode' => 'UM-02', 'nama_mapel' => 'Matematika', 'kelompok' => 'Umum', 'guru_pengampu' => 'Dewi Lestari, M.Pd'],
            ['kode' => 'UM-03', 'nama_mapel' => 'Bahasa Indonesia', 'kelompok' => 'Umum', 'guru_pengampu' => 'Siti Rahayu, S.Pd'],
        ];
        foreach ($mapelList as $m) {
            Mapel::create($m);
        }

        Materi::create([
            'judul' => 'Pengantar HTML dan CSS',
            'mapel' => 'Pemrograman Web',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Struktur dasar halaman web, tag semantik, dan selector CSS modern.',
            'file_path' => 'sample-files/html-css-dasar.pdf',
            'file_name' => 'html-css-dasar.pdf',
            'guru_id' => $guru1->id,
        ]);

        Materi::create([
            'judul' => 'Normalisasi Basis Data',
            'mapel' => 'Basis Data',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Bentuk normal 1NF sampai 3NF beserta studi kasus sistem akademik.',
            'file_path' => 'sample-files/normalisasi.pdf',
            'file_name' => 'normalisasi.pdf',
            'guru_id' => $guru1->id,
        ]);

        Materi::create([
            'judul' => 'Topologi Jaringan Komputer',
            'mapel' => 'Jaringan Dasar',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Jenis topologi bus, star, ring, dan mesh serta keunggulannya.',
            'file_path' => 'sample-files/topologi.pdf',
            'file_name' => 'topologi.pdf',
            'guru_id' => $guru1->id,
        ]);

        Materi::create([
            'judul' => 'Algoritma dan Flowchart',
            'mapel' => 'Informatika',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Konsep dasar pemecahan masalah terstruktur menggunakan pseudocode dan simbol flowchart.',
            'file_path' => 'sample-files/flowchart.pdf',
            'file_name' => 'flowchart.pdf',
            'guru_id' => $guru1->id,
        ]);

        $tugas1 = Tugas::create([
            'judul' => 'Membuat Halaman Profil',
            'mapel' => 'Pemrograman Web',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Buat halaman profil.',
            'deadline' => '20 Des 2026',
            'guru_id' => $guru1->id,
        ]);

        $tugas2 = Tugas::create([
            'judul' => 'ERD Sistem Perpustakaan',
            'mapel' => 'Basis Data',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Rancang ERD lengkap.',
            'deadline' => '24 Des 2026',
            'guru_id' => $guru1->id,
        ]);

        $tugas3 = Tugas::create([
            'judul' => 'Laporan Topologi Jaringan',
            'mapel' => 'Jaringan Dasar',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Bandingkan topologi.',
            'deadline' => '28 Des 2026',
            'guru_id' => $guru1->id,
        ]);

        $kuis1 = Kuis::create([
            'judul' => 'Kuis Dasar Algoritma',
            'mapel' => 'Informatika',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Evaluasi pemahaman dasar algoritma pemrograman dan simbol flowchart.',
            'deadline' => '18 Des 2026',
            'durasi_menit' => 10,
            'guru_id' => $guru1->id,
        ]);

        $soals1 = [
            ['nomor' => 1, 'pertanyaan' => 'Urutan langkah penyelesaian masalah yang runtut disebut...', 'opsi_a' => 'Algoritma', 'opsi_b' => 'Variabel', 'opsi_c' => 'Kompilasi', 'opsi_d' => 'Debugging', 'kunci' => 'A'],
            ['nomor' => 2, 'pertanyaan' => 'Simbol belah ketupat pada flowchart menandakan...', 'opsi_a' => 'Proses', 'opsi_b' => 'Keputusan', 'opsi_c' => 'Input / Output', 'opsi_d' => 'Terminator', 'kunci' => 'B'],
            ['nomor' => 3, 'pertanyaan' => 'Struktur perulangan yang memeriksa kondisi di awal blok adalah...', 'opsi_a' => 'Do-While', 'opsi_b' => 'While', 'opsi_c' => 'Switch', 'opsi_d' => 'Break', 'kunci' => 'B'],
            ['nomor' => 4, 'pertanyaan' => 'Tipe data yang hanya bernilai benar (true) atau salah (false) adalah...', 'opsi_a' => 'Integer', 'opsi_b' => 'String', 'opsi_c' => 'Boolean', 'opsi_d' => 'Float', 'kunci' => 'C'],
            ['nomor' => 5, 'pertanyaan' => 'Proses mencari dan memperbaiki kesalahan pada kode program disebut...', 'opsi_a' => 'Compiling', 'opsi_b' => 'Parsing', 'opsi_c' => 'Debugging', 'opsi_d' => 'Deployment', 'kunci' => 'C'],
        ];
        foreach ($soals1 as $s) {
            KuisSoal::create(array_merge(['kuis_id' => $kuis1->id], $s));
        }

        $kuis2 = Kuis::create([
            'judul' => 'Kuis Pemrograman Web Dasar',
            'mapel' => 'Pemrograman Web',
            'kelas' => 'XII RPL 2',
            'deskripsi' => 'Uji pemahaman struktur semantik HTML5 dan tata letak CSS Flexbox/Grid.',
            'deadline' => '26 Des 2026',
            'durasi_menit' => 15,
            'guru_id' => $guru1->id,
        ]);

        $soals2 = [
            ['nomor' => 1, 'pertanyaan' => 'Tag HTML5 yang digunakan untuk mendefinisikan bagian navigasi utama adalah...', 'opsi_a' => '<nav>', 'opsi_b' => '<section>', 'opsi_c' => '<article>', 'opsi_d' => '<aside>', 'kunci' => 'A'],
            ['nomor' => 2, 'pertanyaan' => 'Properti CSS yang mengatur jarak di dalam batas elemen adalah...', 'opsi_a' => 'margin', 'opsi_b' => 'padding', 'opsi_c' => 'border-spacing', 'opsi_d' => 'gap', 'kunci' => 'B'],
            ['nomor' => 3, 'pertanyaan' => 'Selector CSS yang menargetkan elemen berdasarkan atribut id unik diawali tanda...', 'opsi_a' => '.', 'opsi_b' => '#', 'opsi_c' => '@', 'opsi_d' => '*', 'kunci' => 'B'],
            ['nomor' => 4, 'pertanyaan' => 'Nilai properti display untuk mengaktifkan tata letak kotak fleksibel satu dimensi adalah...', 'opsi_a' => 'grid', 'opsi_b' => 'inline-block', 'opsi_c' => 'flex', 'opsi_d' => 'table', 'kunci' => 'C'],
            ['nomor' => 5, 'pertanyaan' => 'Atribut pada elemen <form> untuk menentukan tujuan pengiriman data adalah...', 'opsi_a' => 'method', 'opsi_b' => 'action', 'opsi_c' => 'enctype', 'opsi_d' => 'target', 'kunci' => 'B'],
        ];
        foreach ($soals2 as $s) {
            KuisSoal::create(array_merge(['kuis_id' => $kuis2->id], $s));
        }

        Submission::create([
            'user_id' => $murid1->id,
            'jenis' => 'Tugas',
            'tugas_id' => $tugas1->id,
            'file_path' => 'tugas/profil-odyantoro.zip',
            'file_name' => 'profil-odyantoro.zip',
            'status' => 'Dinilai',
            'nilai' => 92,
            'feedback' => 'Layout sangat rapi dan responsif. Pertahankan!',
            'is_published' => true,
        ]);

        Submission::create([
            'user_id' => $murid3->id,
            'jenis' => 'Tugas',
            'tugas_id' => $tugas1->id,
            'file_path' => 'tugas/profil-rizky.zip',
            'file_name' => 'profil-rizky.zip',
            'status' => 'Menunggu',
            'nilai' => 85,
            'feedback' => null,
            'is_published' => false,
        ]);

        Submission::create([
            'user_id' => $murid1->id,
            'jenis' => 'Kuis',
            'kuis_id' => $kuis1->id,
            'file_name' => 'Kuis Online',
            'status' => 'Selesai',
            'nilai' => 88,
            'feedback' => 'Pemahaman algoritma dasar sudah sangat baik.',
            'is_published' => true,
        ]);

        Pengumuman::create([
            'judul' => 'Ujian Akhir Semester',
            'isi' => 'Persiapkan proyek akhir RPL — Bu Siti',
            'penulis' => 'Bu Siti',
            'waktu_label' => 'Hari ini',
        ]);

        Pengumuman::create([
            'judul' => 'Tugas ERD Perpustakaan',
            'isi' => 'Kumpulkan dalam format PDF — Pak Hendra',
            'penulis' => 'Pak Hendra',
            'waktu_label' => 'Kemarin',
        ]);
    }
}
