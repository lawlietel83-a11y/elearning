<?php

use App\Http\Controllers\AdminModulController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruModulController;
use App\Http\Controllers\MuridModulController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'maintenance.murid'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::middleware('role:Admin')->group(function () {
        Route::get('/modul/users', [AdminModulController::class, 'users'])->name('modul.users');
        Route::post('/modul/users', [AdminModulController::class, 'storeUser'])->name('modul.users.store');
        Route::delete('/modul/users/{id}', [AdminModulController::class, 'destroyUser'])->name('modul.users.destroy');

        Route::get('/modul/guru', [AdminModulController::class, 'guru'])->name('modul.guru');
        Route::post('/modul/guru', [AdminModulController::class, 'storeGuru'])->name('modul.guru.store');
        Route::delete('/modul/guru/{id}', [AdminModulController::class, 'destroyGuru'])->name('modul.guru.destroy');

        Route::get('/modul/murid', [AdminModulController::class, 'murid'])->name('modul.murid');
        Route::post('/modul/murid', [AdminModulController::class, 'storeMurid'])->name('modul.murid.store');
        Route::delete('/modul/murid/{id}', [AdminModulController::class, 'destroyMurid'])->name('modul.murid.destroy');

        Route::get('/modul/kelas', [AdminModulController::class, 'kelas'])->name('modul.kelas');
        Route::post('/modul/kelas', [AdminModulController::class, 'storeKelas'])->name('modul.kelas.store');
        Route::delete('/modul/kelas/{id}', [AdminModulController::class, 'destroyKelas'])->name('modul.kelas.destroy');

        Route::get('/modul/mapel', [AdminModulController::class, 'mapel'])->name('modul.mapel');
        Route::post('/modul/mapel', [AdminModulController::class, 'storeMapel'])->name('modul.mapel.store');
        Route::delete('/modul/mapel/{id}', [AdminModulController::class, 'destroyMapel'])->name('modul.mapel.destroy');

        Route::get('/sekolah', [AdminModulController::class, 'sekolah'])->name('sekolah');
        Route::post('/sekolah', [AdminModulController::class, 'updateSekolah'])->name('sekolah.update');

        Route::get('/pengaturan', [AdminModulController::class, 'pengaturan'])->name('pengaturan');
        Route::post('/pengaturan', [AdminModulController::class, 'updatePengaturan'])->name('pengaturan.update');
    });

    Route::middleware('role:Guru,Murid')->group(function () {
        Route::get('/modul/materi', [GuruModulController::class, 'materi'])->name('modul.materi');
        Route::get('/modul/tugas', [GuruModulController::class, 'tugas'])->name('modul.tugas');
        Route::get('/modul/kuis', [GuruModulController::class, 'kuis'])->name('modul.kuis');
        Route::get('/modul/nilai', [GuruModulController::class, 'nilai'])->name('modul.nilai');
    });

    Route::middleware('role:Guru')->group(function () {
        Route::post('/modul/materi', [GuruModulController::class, 'storeMateri'])->name('modul.materi.store');
        Route::delete('/modul/materi/{id}', [GuruModulController::class, 'destroyMateri'])->name('modul.materi.destroy');

        Route::post('/modul/tugas', [GuruModulController::class, 'storeTugas'])->name('modul.tugas.store');
        Route::delete('/modul/tugas/{id}', [GuruModulController::class, 'destroyTugas'])->name('modul.tugas.destroy');

        Route::post('/modul/kuis', [GuruModulController::class, 'storeKuis'])->name('modul.kuis.store');
        Route::delete('/modul/kuis/{id}', [GuruModulController::class, 'destroyKuis'])->name('modul.kuis.destroy');

        Route::get('/modul/subs', [GuruModulController::class, 'subs'])->name('modul.subs');
        Route::post('/penilaian/{id}', [GuruModulController::class, 'storePenilaian'])->name('penilaian.store');
        Route::post('/penilaian/{id}/toggle-publish', [GuruModulController::class, 'togglePublish'])->name('penilaian.toggle');
        Route::post('/penilaian-publish-all', [GuruModulController::class, 'publishAll'])->name('penilaian.publishAll');
    });

    Route::middleware('role:Murid')->group(function () {
        Route::post('/tugas/{id}/submit', [MuridModulController::class, 'submitTugas'])->name('tugas.submit');
        Route::get('/kuis/{id}/kerjakan', [MuridModulController::class, 'kerjakanKuis'])->name('kuis.kerjakan');
        Route::post('/kuis/{id}/submit', [MuridModulController::class, 'submitKuis'])->name('kuis.submit');
        Route::get('/status-belajar', [MuridModulController::class, 'statusBelajar'])->name('status.belajar');
    });
});
