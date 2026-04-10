<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Anggota;
use App\Models\Buku;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        // Update status terlambat
        Peminjaman::where('status', 'dipinjam')
            ->where('tgl_kembali_rencana', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        $query = Peminjaman::with(['anggota', 'buku', 'pengembalian']);

        if ($request->search) {
            $query->whereHas('buku', fn($q) => $q->where('judul_buku', 'like', '%' . $request->search . '%'))
                  ->orWhereHas('anggota', fn($q) => $q->where('nama', 'like', '%' . $request->search . '%'));
        }

        $tab = $request->tab ?? 'aktif';
        if ($tab === 'aktif') {
            $query->whereIn('status', ['dipinjam', 'terlambat']);
        } else {
            $query->where('status', 'dikembalikan');
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->get();
        $anggota = Anggota::where('status', 'aktif')->get();
        $buku = Buku::where('stok', '>', 0)->get();
        $countAktif = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $countSelesai = Peminjaman::where('status', 'dikembalikan')->count();

        return view('admin.transaksi.index', compact('peminjaman', 'anggota', 'buku', 'tab', 'countAktif', 'countSelesai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'buku_id' => 'required|exists:buku,id',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali_rencana' => 'required|date|after:tgl_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku tidak tersedia.');
        }

        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'status' => 'dipinjam',
        ]);

        $buku->decrement('stok');
        return back()->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tgl_kembali_aktual' => 'required|date',
            'kondisi_buku' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $denda = Pengembalian::hitungDenda($peminjaman, $request->tgl_kembali_aktual);

        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tgl_kembali_aktual' => $request->tgl_kembali_aktual,
            'denda' => $denda,
            'kondisi_buku' => $request->kondisi_buku,
            'keterangan' => $request->keterangan,
        ]);

        $peminjaman->update(['status' => 'dikembalikan']);
        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Pengembalian berhasil diproses.' . ($denda > 0 ? ' Denda: Rp ' . number_format($denda, 0, ',', '.') : ''));
    }
}
