<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalian';

    protected $fillable = ['peminjaman_id', 'tgl_kembali_aktual', 'denda', 'kondisi_buku', 'keterangan'];

    protected $casts = [
        'tgl_kembali_aktual' => 'date',
        'denda' => 'decimal:2',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public static function hitungDenda(Peminjaman $peminjaman, string $tglKembaliAktual): float
    {
        $rencana = $peminjaman->tgl_kembali_rencana;
        $aktual = \Carbon\Carbon::parse($tglKembaliAktual);
        $selisih = $rencana->diffInDays($aktual, false);
        return $selisih > 0 ? $selisih * 1000 : 0;
    }
}
