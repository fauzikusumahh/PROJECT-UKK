<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $anggota = auth()->user()->anggota;

        // Update status terlambat
        if ($anggota) {
            Peminjaman::where('anggota_id', $anggota->id)
                ->where('status', 'dipinjam')
                ->where('tgl_kembali_rencana', '<', Carbon::today())
                ->update(['status' => 'terlambat']);
        }

        $bukuDipinjam = $anggota ? Peminjaman::where('anggota_id', $anggota->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])->count() : 0;

        $terlambat = $anggota ? Peminjaman::where('anggota_id', $anggota->id)
            ->where('status', 'terlambat')->count() : 0;

        $koleksiBuku = Buku::count();

        // Detail buku terlambat untuk banner & tabel
        $terlambatDetail = $anggota ? Peminjaman::with('buku')
            ->where('anggota_id', $anggota->id)
            ->where('status', 'terlambat')
            ->orderBy('tgl_kembali_rencana')
            ->get() : collect();

        // Hitung total denda saat ini
        $totalDenda = $terlambatDetail->sum(function ($p) {
            return Carbon::today()->diffInDays($p->tgl_kembali_rencana) * 1000;
        });

        $peminjamTerbaru = $anggota ? Peminjaman::with(['buku'])
            ->where('anggota_id', $anggota->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get() : collect();

        return view('siswa.dashboard', compact(
            'bukuDipinjam', 'terlambat', 'koleksiBuku',
            'peminjamTerbaru', 'anggota', 'terlambatDetail', 'totalDenda'
        ));
    }
}
