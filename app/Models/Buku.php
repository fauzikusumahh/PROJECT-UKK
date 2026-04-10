<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = ['nomor_buku', 'judul_buku', 'pengarang', 'penerbit', 'tahun_terbit', 'jenis_buku', 'stok'];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public static function generateNomor(): string
    {
        $last = self::orderBy('id', 'desc')->first();
        $num = $last ? (int) substr($last->nomor_buku, 3) + 1 : 1;
        return 'BK-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
