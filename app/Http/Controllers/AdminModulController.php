<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminModulController extends Controller
{
    public function users(Request $request)
    {
        $q = $request->query('q');
        $users = User::when($q, function ($query, $q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        })
        ->orderBy('id')
        ->paginate(8)
        ->withQueryString();

        return view('admin.users', compact('users', 'q'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:Admin,Guru,Murid'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'] ?: '12345678'),
            'role' => $validated['role'],
            'status' => 'Aktif',
        ]);

        return redirect()->route('modul.users')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Akun yang sedang aktif digunakan tidak dapat dihapus.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus');
    }

    public function guru(Request $request)
    {
        $q = $request->query('q');
        $gurus = User::where('role', 'Guru')
            ->when($q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('nip_nis', 'like', "%{$q}%")
                        ->orWhere('mapel', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $mapels = Mapel::all();
        $kelasList = Kelas::all();

        return view('admin.guru', compact('gurus', 'mapels', 'kelasList', 'q'));
    }

    public function storeGuru(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nip_nis' => ['required', 'string', 'max:50'],
            'mapel' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:100'],
            'status' => ['nullable', 'in:Aktif,Cuti,Nonaktif'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make('12345678'),
            'role' => 'Guru',
            'status' => $validated['status'] ?? 'Aktif',
            'nip_nis' => $validated['nip_nis'],
            'mapel' => $validated['mapel'],
            'kelas' => $validated['kelas'],
        ]);

        return redirect()->route('modul.guru')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyGuru($id)
    {
        User::where('role', 'Guru')->findOrFail($id)->delete();
        return back()->with('success', 'Data guru berhasil dihapus');
    }

    public function murid(Request $request)
    {
        $q = $request->query('q');
        $murids = User::where('role', 'Murid')
            ->when($q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('nip_nis', 'like', "%{$q}%")
                        ->orWhere('kelas', 'like', "%{$q}%")
                        ->orWhere('jurusan', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $kelasList = Kelas::all();

        return view('admin.murid', compact('murids', 'kelasList', 'q'));
    }

    public function storeMurid(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nip_nis' => ['required', 'string', 'max:50'],
            'kelas' => ['required', 'string', 'max:100'],
            'jurusan' => ['required', 'string', 'max:150'],
            'status' => ['nullable', 'in:Aktif,Cuti,Nonaktif'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make('12345678'),
            'role' => 'Murid',
            'status' => $validated['status'] ?? 'Aktif',
            'nip_nis' => $validated['nip_nis'],
            'kelas' => $validated['kelas'],
            'jurusan' => $validated['jurusan'],
        ]);

        return redirect()->route('modul.murid')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyMurid($id)
    {
        User::where('role', 'Murid')->findOrFail($id)->delete();
        return back()->with('success', 'Data murid berhasil dihapus');
    }

    public function kelas(Request $request)
    {
        $q = $request->query('q');
        $kelasList = Kelas::when($q, function ($query, $q) {
            $query->where('nama_kelas', 'like', "%{$q}%")
                ->orWhere('wali_kelas', 'like', "%{$q}%")
                ->orWhere('jurusan', 'like', "%{$q}%");
        })
        ->orderBy('id')
        ->paginate(8)
        ->withQueryString();

        $gurus = User::where('role', 'Guru')->get();

        return view('admin.kelas', compact('kelasList', 'gurus', 'q'));
    }

    public function storeKelas(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:100'],
            'wali_kelas' => ['required', 'string', 'max:150'],
            'jurusan' => ['required', 'string', 'max:150'],
            'jumlah_murid' => ['required', 'integer', 'min:1', 'max:60'],
            'tahun_ajaran' => ['required', 'string', 'max:50'],
        ]);

        Kelas::create($validated);

        return redirect()->route('modul.kelas')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyKelas($id)
    {
        Kelas::findOrFail($id)->delete();
        return back()->with('success', 'Data kelas berhasil dihapus');
    }

    public function mapel(Request $request)
    {
        $q = $request->query('q');
        $mapels = Mapel::when($q, function ($query, $q) {
            $query->where('kode', 'like', "%{$q}%")
                ->orWhere('nama_mapel', 'like', "%{$q}%")
                ->orWhere('guru_pengampu', 'like', "%{$q}%");
        })
        ->orderBy('id')
        ->paginate(8)
        ->withQueryString();

        $gurus = User::where('role', 'Guru')->get();

        return view('admin.mapel', compact('mapels', 'gurus', 'q'));
    }

    public function storeMapel(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30'],
            'nama_mapel' => ['required', 'string', 'max:150'],
            'kelompok' => ['required', 'in:Umum,Kejuruan'],
            'guru_pengampu' => ['required', 'string', 'max:150'],
        ]);

        Mapel::create($validated);

        return redirect()->route('modul.mapel')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroyMapel($id)
    {
        Mapel::findOrFail($id)->delete();
        return back()->with('success', 'Mata pelajaran berhasil dihapus');
    }

    public function sekolah()
    {
        $sekolah = Sekolah::firstOrFail();
        return view('admin.sekolah', compact('sekolah'));
    }

    public function updateSekolah(Request $request)
    {
        $sekolah = Sekolah::firstOrFail();
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'npsn' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:155'],
            'kepala_sekolah' => ['required', 'string', 'max:155'],
            'motto' => ['nullable', 'string', 'max:155'],
            'kompetensi_keahlian' => ['nullable', 'string', 'max:255'],
        ]);

        $sekolah->update($validated);

        return redirect()->route('sekolah')->with('success', 'Data sekolah berhasil diperbarui');
    }

    public function pengaturan()
    {
        $user = auth()->user();
        $sekolah = Sekolah::firstOrFail();
        return view('admin.pengaturan', compact('user', 'sekolah'));
    }

    public function updatePengaturan(Request $request)
    {
        $sekolah = Sekolah::firstOrFail();
        $sekolah->update([
            'notifikasi_email' => $request->boolean('notifikasi_email'),
            'notifikasi_sistem' => $request->boolean('notifikasi_sistem'),
            'mode_pemeliharaan' => $request->boolean('mode_pemeliharaan'),
        ]);

        return redirect()->route('pengaturan')->with('success', 'Pengaturan keamanan & notifikasi berhasil disimpan');
    }
}
