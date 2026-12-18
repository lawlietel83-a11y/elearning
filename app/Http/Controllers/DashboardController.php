<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\Mapel;
use App\Models\Materi;
use App\Models\Pengumuman;
use App\Models\Sekolah;
use App\Models\Submission;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $sekolah = Sekolah::first();

        if ($user->role === 'Admin') {
            $stats = [
                'total_users' => User::count(),
                'total_guru' => User::where('role', 'Guru')->count(),
                'total_murid' => User::where('role', 'Murid')->count(),
                'total_kelas' => Kelas::count(),
                'total_mapel' => Mapel::count(),
            ];

            $chartData = [
                ['label' => 'Jun', 'value' => 820, 'active' => false],
                ['label' => 'Jul', 'value' => 910, 'active' => false],
                ['label' => 'Agu', 'value' => 880, 'active' => false],
                ['label' => 'Sep', 'value' => 1010, 'active' => false],
                ['label' => 'Okt', 'value' => 1090, 'active' => false],
                ['label' => 'Nov', 'value' => 1175, 'active' => true],
            ];

            return view('admin.dashboard', compact('user', 'sekolah', 'stats', 'chartData'));
        }

        if ($user->role === 'Guru') {
            $stats = [
                'total_materi' => Materi::count(),
                'total_tugas' => Tugas::count(),
                'total_kuis' => Kuis::count(),
                'total_pengumpulan' => Submission::where('jenis', 'Tugas')->count(),
                'menunggu_pemeriksaan' => Submission::where('status', 'Menunggu')->count(),
            ];

            $chartData = [
                ['label' => 'Sen', 'value' => 12, 'active' => false],
                ['label' => 'Sel', 'value' => 18, 'active' => false],
                ['label' => 'Rab', 'value' => 9, 'active' => false],
                ['label' => 'Kam', 'value' => 22, 'active' => false],
                ['label' => 'Jum', 'value' => 16, 'active' => false],
                ['label' => 'Sab', 'value' => 25, 'active' => false],
                ['label' => 'Min', 'value' => 14, 'active' => true],
            ];

            $perluDiperiksa = Submission::with(['user', 'tugas', 'kuis'])
                ->where('status', 'Menunggu')
                ->latest()
                ->take(5)
                ->get();

            return view('guru.dashboard', compact('user', 'stats', 'chartData', 'perluDiperiksa'));
        }

        // Murid Dashboard
        $kelas = $user->kelas ?: 'XII RPL 2';
        $totalMateri = Materi::where('kelas', $kelas)->count();

        $tugasKelas = Tugas::where('kelas', $kelas)->get();
        $kuisKelas = Kuis::where('kelas', $kelas)->get();

        $submittedTugasIds = Submission::where('user_id', $user->id)
            ->where('jenis', 'Tugas')
            ->pluck('tugas_id')
            ->toArray();

        $submittedKuisIds = Submission::where('user_id', $user->id)
            ->where('jenis', 'Kuis')
            ->pluck('kuis_id')
            ->toArray();

        $unsubmittedItems = collect();
        foreach ($kuisKelas as $k) {
            if (! in_array($k->id, $submittedKuisIds)) {
                $unsubmittedItems->push([
                    'id' => $k->id,
                    'jenis' => 'Kuis',
                    'judul' => $k->judul,
                    'mapel' => $k->mapel,
                    'deadline' => $k->deadline,
                    'url' => route('kuis.kerjakan', $k->id),
                ]);
            }
        }
        foreach ($tugasKelas as $t) {
            if (! in_array($t->id, $submittedTugasIds)) {
                $unsubmittedItems->push([
                    'id' => $t->id,
                    'jenis' => 'Tugas',
                    'judul' => $t->judul,
                    'mapel' => $t->mapel,
                    'deadline' => $t->deadline,
                    'url' => route('modul.tugas'),
                ]);
            }
        }

        $aktifCount = $unsubmittedItems->count();
        $selesaiCount = Submission::where('user_id', $user->id)->count();

        $latestGrade = Submission::with(['tugas', 'kuis'])
            ->where('user_id', $user->id)
            ->where('is_published', true)
            ->whereNotNull('nilai')
            ->latest()
            ->first();

        $deadlines = $unsubmittedItems->take(4);
        $pengumumans = Pengumuman::latest()->take(4)->get();

        return view('murid.dashboard', compact(
            'user',
            'totalMateri',
            'aktifCount',
            'selesaiCount',
            'latestGrade',
            'deadlines',
            'pengumumans'
        ));
    }
}
