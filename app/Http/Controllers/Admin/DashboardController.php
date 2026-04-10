<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Update status terlambat
        Peminjaman::where('status', 'dipinjam')
            ->where('tgl_kembali_rencana', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        $totalBuku = Buku::sum('stok');
        $anggotaAktif = Anggota::where('status', 'aktif')->count();
        $peminjamAktif = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $terlambat = Peminjaman::where('status', 'terlambat')->count();

        $peminjamTerbaru = Peminjaman::with(['anggota', 'buku'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'anggotaAktif', 'peminjamAktif', 'terlambat', 'peminjamTerbaru'
        ));
    }
}
