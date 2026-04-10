<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();
        if ($request->search) {
            $query->where('judul_buku', 'like', '%' . $request->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $request->search . '%');
        }
        $buku = $query->orderBy('judul_buku')->get();
        return view('admin.buku.index', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'jenis_buku' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        Buku::create([
            'nomor_buku' => Buku::generateNomor(),
            'judul_buku' => $request->judul_buku,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'jenis_buku' => $request->jenis_buku,
            'stok' => $request->stok,
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan.');
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'jenis_buku' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        $buku->update($request->only(['judul_buku', 'pengarang', 'penerbit', 'tahun_terbit', 'jenis_buku', 'stok']));
        return back()->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return back()->with('success', 'Buku berhasil dihapus.');
    }
}
