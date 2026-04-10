<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::with('user');
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('nomor_anggota', 'like', '%' . $request->search . '%');
        }
        $anggota = $query->orderBy('nomor_anggota')->get();
        return view('admin.anggota.index', compact('anggota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:anggota,nis',
            'kelas' => 'required|string|max:50',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'status' => 'required|in:aktif,non-aktif',
        ]);

        $user = User::create([
            'name' => $request->nama,
            'username' => $request->username,
            'email' => $request->username . '@perpustakaan.com',
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        Anggota::create([
            'nomor_anggota' => Anggota::generateNomor(),
            'user_id' => $user->id,
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:anggota,nis,' . $anggota->id,
            'kelas' => 'required|string|max:50',
            'status' => 'required|in:aktif,non-aktif',
        ]);

        $anggota->update($request->only(['nama', 'nis', 'kelas', 'status']));
        $anggota->user->update(['name' => $request->nama]);

        return back()->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->user->delete();
        return back()->with('success', 'Anggota berhasil dihapus.');
    }
}
