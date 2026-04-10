<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $anggota = auth()->user()->anggota;

        if ($anggota) {
            Peminjaman::where('anggota_id', $anggota->id)
                ->where('status', 'dipinjam')
                ->where('tgl_kembali_rencana', '<', Carbon::today())
                ->update(['status' => 'terlambat']);
        }

        $peminjaman = $anggota ? Peminjaman::with(['buku'])
            ->where('anggota_id', $anggota->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->orderBy('tgl_kembali_rencana')
            ->get() : collect();

        // Hitung total denda saat ini
        $totalDenda = $peminjaman->sum(function ($p) {
            $selisih = Carbon::today()->diffInDays($p->tgl_kembali_rencana, false);
            return $selisih < 0 ? abs($selisih) * 1000 : 0;
        });

        return view('siswa.pengembalian.index', compact('peminjaman', 'totalDenda'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        $anggota = auth()->user()->anggota;

        if (!$anggota || $peminjaman->anggota_id !== $anggota->id) {
            return back()->with('error', 'Akses tidak diizinkan.');
        }

        $tglAktual = Carbon::today()->toDateString();
        $denda = Pengembalian::hitungDenda($peminjaman, $tglAktual);

        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tgl_kembali_aktual' => $tglAktual,
            'denda' => $denda,
            'kondisi_buku' => 'baik',
            'keterangan' => null,
        ]);

        $peminjaman->update(['status' => 'dikembalikan']);
        $peminjaman->buku->increment('stok');

        $msg = 'Buku berhasil dikembalikan.';
        if ($denda > 0) {
            $msg .= ' Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.');
        }

        return back()->with('success', $msg);
    }
}
