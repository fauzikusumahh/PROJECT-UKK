<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = ['anggota_id', 'buku_id', 'tgl_pinjam', 'tgl_kembali_rencana', 'status'];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali_rencana' => 'date',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function updateStatusTerlambat(): void
    {
        if ($this->status === 'dipinjam' && Carbon::today()->gt($this->tgl_kembali_rencana)) {
            $this->update(['status' => 'terlambat']);
        }
    }
}
