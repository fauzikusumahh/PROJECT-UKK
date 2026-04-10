<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul_buku', 'like', '%' . $request->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->jenis) {
            $query->where('jenis_buku', $request->jenis);
        }

        $buku      = $query->orderBy('judul_buku')->get();
        $jenisList = Buku::distinct()->orderBy('jenis_buku')->pluck('jenis_buku');

        return view('siswa.peminjaman.index', compact('buku', 'jenisList'));
    }

    public function pinjam(Request $request)
    {
        $anggota = auth()->user()->anggota;

        if (!$anggota || $anggota->status !== 'aktif') {
            return back()->with('error', 'Akun Anda tidak aktif atau belum terdaftar sebagai anggota.');
        }

        $request->validate([
            'buku_id'    => 'required|exists:buku,id',
            'lama_pinjam' => 'required|integer|min:1|max:30',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku tidak tersedia.');
        }

        // Cek apakah sudah meminjam buku yang sama
        $sudahPinjam = Peminjaman::where('anggota_id', $anggota->id)
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Anda sudah meminjam buku ini.');
        }

        $lamaPinjam = (int) $request->lama_pinjam;

        Peminjaman::create([
            'anggota_id'          => $anggota->id,
            'buku_id'             => $buku->id,
            'tgl_pinjam'          => Carbon::today(),
            'tgl_kembali_rencana' => Carbon::today()->addDays($lamaPinjam),
            'status'              => 'dipinjam',
        ]);

        $buku->decrement('stok');
        return back()->with('success', "Buku berhasil dipinjam selama {$lamaPinjam} hari. Harap dikembalikan sebelum " . Carbon::today()->addDays($lamaPinjam)->format('d/m/Y') . '.');
    }
}
