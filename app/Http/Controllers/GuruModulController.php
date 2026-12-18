<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\KuisSoal;
use App\Models\Mapel;
use App\Models\Materi;
use App\Models\Submission;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruModulController extends Controller
{
    public function materi(Request $request)
    {
        $user = Auth::user();
        $q = $request->query('q');
        $filter = $request->query('filter', 'Semua');

        if ($user->role === 'Murid') {
            $kelas = $user->kelas ?: 'XII RPL 2';
            $allMateris = Materi::where('kelas', $kelas)->get();
            $mapelList = $allMateris->pluck('mapel')->unique()->sort()->values();

            $materis = Materi::where('kelas', $kelas)
                ->when($filter && $filter !== 'Semua', fn($query) => $query->where('mapel', $filter))
                ->when($q, function ($query, $q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('judul', 'like', "%{$q}%")
                            ->orWhere('mapel', 'like', "%{$q}%")
                            ->orWhere('deskripsi', 'like', "%{$q}%");
                    });
                })
                ->orderBy('id')
                ->get();

            return view('murid.materi', compact('materis', 'mapelList', 'filter', 'q'));
        }

        // Guru view
        $materis = Materi::when($q, function ($query, $q) {
            $query->where('judul', 'like', "%{$q}%")
                ->orWhere('mapel', 'like', "%{$q}%")
                ->orWhere('kelas', 'like', "%{$q}%");
        })
        ->orderBy('id')
        ->paginate(9)
        ->withQueryString();

        $mapels = Mapel::all();
        $kelasList = Kelas::all();

        return view('guru.materi', compact('materis', 'mapels', 'kelasList', 'q'));
    }

    public function storeMateri(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mapel' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'file_materi' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg,doc,docx,ppt,pptx', 'max:10240'],
        ]);

        $filePath = 'sample-files/html-css-dasar.pdf';
        $fileName = 'materi-' . time() . '.pdf';

        if ($request->hasFile('file_materi')) {
            $file = $request->file('file_materi');
            $fileName = $file->getClientOriginalName();
            $stored = $file->store('materi', 'public');
            $filePath = 'storage/' . $stored;
        }

        Materi::create([
            'judul' => $validated['judul'],
            'mapel' => $validated['mapel'],
            'kelas' => $validated['kelas'],
            'deskripsi' => $validated['deskripsi'] ?? 'Materi pembelajaran kelas ' . $validated['kelas'],
            'file_path' => $filePath,
            'file_name' => $fileName,
            'guru_id' => Auth::id(),
        ]);

        return redirect()->route('modul.materi')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyMateri($id)
    {
        Materi::findOrFail($id)->delete();
        return back()->with('success', 'Materi pembelajaran berhasil dihapus');
    }

    public function tugas(Request $request)
    {
        $user = Auth::user();
        $q = $request->query('q');

        if ($user->role === 'Murid') {
            $kelas = $user->kelas ?: 'XII RPL 2';
            $tugasList = Tugas::where('kelas', $kelas)
                ->when($q, function ($query, $q) {
                    $query->where('judul', 'like', "%{$q}%")
                        ->orWhere('mapel', 'like', "%{$q}%");
                })
                ->orderBy('id')
                ->get();

            $submissions = Submission::where('user_id', $user->id)
                ->where('jenis', 'Tugas')
                ->get()
                ->keyBy('tugas_id');

            return view('murid.tugas', compact('user', 'tugasList', 'submissions', 'q'));
        }

        // Guru view
        $tugasList = Tugas::when($q, function ($query, $q) {
            $query->where('judul', 'like', "%{$q}%")
                ->orWhere('mapel', 'like', "%{$q}%")
                ->orWhere('kelas', 'like', "%{$q}%");
        })
        ->orderBy('id')
        ->paginate(9)
        ->withQueryString();

        $mapels = Mapel::all();
        $kelasList = Kelas::all();

        return view('guru.tugas', compact('tugasList', 'mapels', 'kelasList', 'q'));
    }

    public function storeTugas(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mapel' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['required', 'string', 'max:100'],
        ]);

        Tugas::create([
            'judul' => $validated['judul'],
            'mapel' => $validated['mapel'],
            'kelas' => $validated['kelas'],
            'deskripsi' => $validated['deskripsi'] ?? 'Kerjakan tugas sesuai instruksi guru.',
            'deadline' => $validated['deadline'],
            'guru_id' => Auth::id(),
        ]);

        return redirect()->route('modul.tugas')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyTugas($id)
    {
        Tugas::findOrFail($id)->delete();
        return back()->with('success', 'Tugas berhasil dihapus');
    }

    public function kuis(Request $request)
    {
        $user = Auth::user();
        $q = $request->query('q');

        if ($user->role === 'Murid') {
            $kelas = $user->kelas ?: 'XII RPL 2';
            $kuisList = Kuis::withCount('soals')
                ->where('kelas', $kelas)
                ->when($q, function ($query, $q) {
                    $query->where('judul', 'like', "%{$q}%")
                        ->orWhere('mapel', 'like', "%{$q}%");
                })
                ->orderBy('id')
                ->get();

            $submissions = Submission::where('user_id', $user->id)
                ->where('jenis', 'Kuis')
                ->get()
                ->keyBy('kuis_id');

            return view('murid.kuis_list', compact('user', 'kuisList', 'submissions', 'q'));
        }

        // Guru view
        $kuisList = Kuis::withCount('soals')
            ->when($q, function ($query, $q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('mapel', 'like', "%{$q}%")
                    ->orWhere('kelas', 'like', "%{$q}%");
            })
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $mapels = Mapel::all();
        $kelasList = Kelas::all();

        return view('guru.kuis', compact('kuisList', 'mapels', 'kelasList', 'q'));
    }

    public function storeKuis(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mapel' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['required', 'string', 'max:100'],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:180'],
        ]);

        $kuis = Kuis::create([
            'judul' => $validated['judul'],
            'mapel' => $validated['mapel'],
            'kelas' => $validated['kelas'],
            'deskripsi' => $validated['deskripsi'] ?? 'Kuis pilihan ganda mata pelajaran ' . $validated['mapel'],
            'deadline' => $validated['deadline'],
            'durasi_menit' => $validated['durasi_menit'],
            'guru_id' => Auth::id(),
        ]);

        // Seed 5 default questions for the newly created quiz so students can take it right away
        for ($i = 1; $i <= 5; $i++) {
            KuisSoal::create([
                'kuis_id' => $kuis->id,
                'nomor' => $i,
                'pertanyaan' => "Soal latihan nomor {$i} untuk {$validated['judul']} ({$validated['mapel']}). Pilih jawaban yang paling tepat:",
                'opsi_a' => 'Konsep Dasar A (Jawaban Benar)',
                'opsi_b' => 'Pendekatan Alternatif B',
                'opsi_c' => 'Implementasi Sekunder C',
                'opsi_d' => 'Evaluasi Tambahan D',
                'kunci' => 'A',
            ]);
        }

        return redirect()->route('modul.kuis')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyKuis($id)
    {
        Kuis::findOrFail($id)->delete();
        return back()->with('success', 'Kuis berhasil dihapus');
    }

    public function subs(Request $request)
    {
        $q = $request->query('q');
        $submissions = Submission::with(['user', 'tugas', 'kuis'])
            ->when($q, function ($query, $q) {
                $query->whereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('tugas', fn($t) => $t->where('judul', 'like', "%{$q}%"))
                    ->orWhereHas('kuis', fn($k) => $k->where('judul', 'like', "%{$q}%"));
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('guru.subs', compact('submissions', 'q'));
    }

    public function storePenilaian(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);
        $validated = $request->validate([
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string', 'max:500'],
        ]);

        $submission->update([
            'nilai' => $validated['nilai'],
            'feedback' => $validated['feedback'],
            'status' => $submission->jenis === 'Kuis' ? 'Selesai' : 'Dinilai',
        ]);

        return back()->with('success', 'Nilai dan feedback berhasil disimpan');
    }

    public function nilai(Request $request)
    {
        $user = Auth::user();
        $q = $request->query('q');

        if ($user->role === 'Murid') {
            $published = Submission::with(['tugas', 'kuis'])
                ->where('user_id', $user->id)
                ->where('is_published', true)
                ->whereNotNull('nilai')
                ->when($q, function ($query, $q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->whereHas('tugas', fn($t) => $t->where('judul', 'like', "%{$q}%"))
                            ->orWhereHas('kuis', fn($k) => $k->where('judul', 'like', "%{$q}%"));
                    });
                })
                ->orderBy('id')
                ->get();

            $avgNilai = $published->count() > 0 ? round($published->avg('nilai')) : 0;
            $countTugas = $published->where('jenis', 'Tugas')->count();
            $countKuis = $published->where('jenis', 'Kuis')->count();

            return view('murid.nilai', compact('published', 'avgNilai', 'countTugas', 'countKuis', 'q'));
        }

        // Guru view
        $penilaians = Submission::with(['user', 'tugas', 'kuis'])
            ->whereNotNull('nilai')
            ->when($q, function ($query, $q) {
                $query->whereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('tugas', fn($t) => $t->where('judul', 'like', "%{$q}%"))
                    ->orWhereHas('kuis', fn($k) => $k->where('judul', 'like', "%{$q}%"));
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('guru.nilai', compact('penilaians', 'q'));
    }

    public function togglePublish($id)
    {
        $submission = Submission::findOrFail($id);
        $submission->update([
            'is_published' => ! $submission->is_published,
        ]);

        $msg = $submission->is_published
            ? 'Nilai berhasil dipublikasikan ke murid'
            : 'Publikasi nilai ditarik kembali ke Draft';

        return back()->with('success', $msg);
    }

    public function publishAll()
    {
        Submission::whereNotNull('nilai')->update(['is_published' => true]);
        return back()->with('success', 'Semua nilai berhasil dipublikasikan ke murid');
    }
}
