<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    public function index(Request $request)
    {
        // ── Tab: aktif (masih terlambat belum dikembalikan) | selesai (sudah dikembalikan & kena denda)
        $tab = $request->tab ?? 'aktif';

        if ($tab === 'aktif') {
            // Peminjaman yang statusnya terlambat (belum dikembalikan)
            $query = Peminjaman::with(['anggota.user', 'buku'])
                ->where('status', 'terlambat');

            if ($request->search) {
                $query->whereHas('anggota', fn($q) =>
                    $q->where('nama', 'like', '%'.$request->search.'%')
                      ->orWhere('nis',  'like', '%'.$request->search.'%')
                );
            }

            $data = $query->orderBy('tgl_kembali_rencana')->get()
                ->map(function ($p) {
                    $hari  = Carbon::today()->diffInDays($p->tgl_kembali_rencana);
                    return (object)[
                        'id'              => $p->id,
                        'nama'            => $p->anggota->nama,
                        'nis'             => $p->anggota->nis,
                        'kelas'           => $p->anggota->kelas,
                        'nomor_anggota'   => $p->anggota->nomor_anggota,
                        'judul_buku'      => $p->buku->judul_buku,
                        'tgl_pinjam'      => $p->tgl_pinjam,
                        'tgl_batas'       => $p->tgl_kembali_rencana,
                        'tgl_kembali'     => null,
                        'hari_terlambat'  => $hari,
                        'denda'           => $hari * 1000,
                        'kondisi_buku'    => '-',
                        'keterangan'      => 'Belum dikembalikan',
                        'status'          => 'belum_kembali',
                    ];
                });
        } else {
            // Pengembalian yang dendanya > 0 (sudah dikembalikan tapi terlambat)
            $query = Pengembalian::with(['peminjaman.anggota.user', 'peminjaman.buku'])
                ->where('denda', '>', 0);

            if ($request->search) {
                $query->whereHas('peminjaman.anggota', fn($q) =>
                    $q->where('nama', 'like', '%'.$request->search.'%')
                      ->orWhere('nis',  'like', '%'.$request->search.'%')
                );
            }

            $data = $query->orderBy('created_at', 'desc')->get()
                ->map(function ($pen) {
                    $p    = $pen->peminjaman;
                    $hari = $p->tgl_kembali_rencana->diffInDays($pen->tgl_kembali_aktual);
                    return (object)[
                        'id'             => $pen->id,
                        'nama'           => $p->anggota->nama,
                        'nis'            => $p->anggota->nis,
                        'kelas'          => $p->anggota->kelas,
                        'nomor_anggota'  => $p->anggota->nomor_anggota,
                        'judul_buku'     => $p->buku->judul_buku,
                        'tgl_pinjam'     => $p->tgl_pinjam,
                        'tgl_batas'      => $p->tgl_kembali_rencana,
                        'tgl_kembali'    => $pen->tgl_kembali_aktual,
                        'hari_terlambat' => $hari,
                        'denda'          => $pen->denda,
                        'kondisi_buku'   => $pen->kondisi_buku,
                        'keterangan'     => $pen->keterangan ?? '-',
                        'status'         => 'sudah_kembali',
                    ];
                });
        }

        // Summary stats
        $totalAktif   = Peminjaman::where('status', 'terlambat')->count();
        $totalSelesai = Pengembalian::where('denda', '>', 0)->count();
        $totalDenda   = Pengembalian::where('denda', '>', 0)->sum('denda');
        $dendaAktif   = Peminjaman::where('status', 'terlambat')->get()
            ->sum(fn($p) => Carbon::today()->diffInDays($p->tgl_kembali_rencana) * 1000);

        return view('admin.denda.index', compact(
            'data', 'tab', 'totalAktif', 'totalSelesai', 'totalDenda', 'dendaAktif'
        ));
    }
}
