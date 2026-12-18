<?php

namespace App\Http\Controllers;

use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Submission;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MuridModulController extends Controller
{
    public function submitTugas(Request $request, $id)
    {
        $user = Auth::user();
        $tugas = Tugas::findOrFail($id);

        $request->validate([
            'file_jawaban' => ['required', 'file', 'max:20480'],
        ], [
            'file_jawaban.required' => 'Silakan pilih file jawaban terlebih dahulu.',
        ]);

        $file = $request->file('file_jawaban');
        $fileName = $file->getClientOriginalName();
        $stored = $file->store('tugas', 'public');

        Submission::updateOrCreate(
            [
                'user_id' => $user->id,
                'jenis' => 'Tugas',
                'tugas_id' => $tugas->id,
            ],
            [
                'file_path' => 'storage/' . $stored,
                'file_name' => $fileName,
                'status' => 'Menunggu',
            ]
        );

        return redirect()->route('modul.tugas')->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function kerjakanKuis($id)
    {
        $kuis = Kuis::with('soals')->findOrFail($id);
        return view('murid.kuis_kerjakan', compact('kuis'));
    }

    public function submitKuis(Request $request, $id)
    {
        $user = Auth::user();
        $kuis = Kuis::with('soals')->findOrFail($id);
        $jawaban = $request->input('jawaban', []);

        $totalSoal = $kuis->soals->count();
        $benar = 0;

        foreach ($kuis->soals as $soal) {
            $ans = $jawaban[$soal->id] ?? null;
            if ($ans && strtoupper($ans) === strtoupper($soal->kunci)) {
                $benar++;
            }
        }

        $skor = $totalSoal > 0 ? (int) round(($benar / $totalSoal) * 100) : 100;

        Submission::updateOrCreate(
            [
                'user_id' => $user->id,
                'jenis' => 'Kuis',
                'kuis_id' => $kuis->id,
            ],
            [
                'file_name' => 'Kuis Online',
                'status' => 'Selesai',
                'nilai' => $skor,
                'feedback' => $skor >= 80
                    ? 'Pemahaman materi sangat baik. Pertahankan!'
                    : 'Terus berlatih dan pelajari kembali materi terkait.',
                'is_published' => true,
            ]
        );

        return redirect()->route('modul.nilai')->with('success', "Kuis selesai dikerjakan! Skor Anda: {$skor}");
    }

    public function statusBelajar()
    {
        $user = Auth::user();
        $kelas = $user->kelas ?: 'XII RPL 2';

        $materiTersedia = Materi::where('kelas', $kelas)->count();
        $totalItem = Tugas::where('kelas', $kelas)->count() + Kuis::where('kelas', $kelas)->count();
        $selesaiCount = Submission::where('user_id', $user->id)->count();
        $belumSelesai = max(0, $totalItem - $selesaiCount);
        $progress = $totalItem > 0 ? (int) round(($selesaiCount / $totalItem) * 100) : 0;

        $perkembanganNilai = [
            ['label' => 'Okt 1', 'value' => 78, 'active' => false],
            ['label' => 'Okt 2', 'value' => 82, 'active' => false],
            ['label' => 'Nov 1', 'value' => 86, 'active' => false],
            ['label' => 'Nov 2', 'value' => 88, 'active' => false],
            ['label' => 'Des 1', 'value' => 92, 'active' => true],
        ];

        return view('murid.status_belajar', compact(
            'user',
            'materiTersedia',
            'selesaiCount',
            'belumSelesai',
            'progress',
            'perkembanganNilai'
        ));
    }
}
