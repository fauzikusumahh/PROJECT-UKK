<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = ['nomor_anggota', 'user_id', 'nama', 'nis', 'kelas', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public static function generateNomor(): string
    {
        $last = self::orderBy('id', 'desc')->first();
        $num = $last ? (int) substr($last->nomor_anggota, 4) + 1 : 1;
        return 'ANG-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
