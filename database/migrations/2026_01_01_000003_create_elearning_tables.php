<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sekolahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('npsn')->nullable();
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('kepala_sekolah')->nullable();
            $table->string('motto')->nullable();
            $table->string('akreditasi')->default('Terakreditasi A');
            $table->string('kompetensi_keahlian')->default('APHP, DKV, Kuliner, LPS, RPL');
            $table->string('naungan')->default('Pemerintah Provinsi Jawa Timur - Dinas Pendidikan');
            $table->string('tahun_ajaran')->default('2026/2027 Ganjil');
            $table->boolean('notifikasi_email')->default(true);
            $table->boolean('notifikasi_sistem')->default(true);
            $table->boolean('mode_pemeliharaan')->default(false);
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
            $table->string('wali_kelas');
            $table->string('jurusan');
            $table->integer('jumlah_murid')->default(35);
            $table->string('tahun_ajaran')->default('2026/2027');
            $table->timestamps();
        });

        Schema::create('mapels', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_mapel');
            $table->enum('kelompok', ['Umum', 'Kejuruan'])->default('Kejuruan');
            $table->string('guru_pengampu');
            $table->timestamps();
        });

        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('mapel');
            $table->string('kelas');
            $table->text('deskripsi')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('mapel');
            $table->string('kelas');
            $table->text('deskripsi')->nullable();
            $table->string('deadline');
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('kuis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('mapel');
            $table->string('kelas');
            $table->text('deskripsi')->nullable();
            $table->string('deadline');
            $table->integer('durasi_menit')->default(10);
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('kuis_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $table->integer('nomor');
            $table->text('pertanyaan');
            $table->string('opsi_a');
            $table->string('opsi_b');
            $table->string('opsi_c');
            $table->string('opsi_d');
            $table->enum('kunci', ['A', 'B', 'C', 'D'])->default('A');
            $table->timestamps();
        });

        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis', ['Tugas', 'Kuis'])->default('Tugas');
            $table->foreignId('tugas_id')->nullable()->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('kuis_id')->nullable()->constrained('kuis')->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->enum('status', ['Menunggu', 'Dinilai', 'Selesai'])->default('Menunggu');
            $table->integer('nilai')->nullable();
            $table->text('feedback')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('isi');
            $table->string('penulis');
            $table->string('waktu_label')->default('Hari ini');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumumans');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('kuis_soals');
        Schema::dropIfExists('kuis');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('materis');
        Schema::dropIfExists('mapels');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('sekolahs');
    }
};
