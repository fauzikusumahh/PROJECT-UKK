@extends('layouts.app')

@push('styles')
<style>
    .page-header { margin-bottom: 20px; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1e293b; }
    .page-header p { font-size: 13px; color: #64748b; margin-top: 2px; }
    .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .search-bar {
        display: flex; align-items: center; gap: 8px;
        border: 1px solid #d1d5db; border-radius: 6px; padding: 8px 12px;
        background: #fff; width: 260px;
    }
    .search-bar svg { width: 15px; height: 15px; color: #9ca3af; flex-shrink: 0; }
    .search-bar input { border: none; outline: none; font-size: 13px; color: #374151; width: 100%; }
    .btn-primary {
        padding: 9px 16px; background: #2563eb; color: #fff; border: none;
        border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
        display: flex; align-items: center; gap: 6px; transition: background 0.15s;
    }
    .btn-primary:hover { background: #1d4ed8; }
    .tabs { display: flex; gap: 4px; margin-bottom: 16px; }
    .tab {
        padding: 7px 16px; border-radius: 6px; font-size: 13px; font-weight: 500;
        cursor: pointer; text-decoration: none; color: #64748b; background: #f1f5f9;
        border: none; transition: all 0.15s;
    }
    .tab.active { background: #2563eb; color: #fff; }
    .table-card { background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
        padding: 12px 16px; text-align: left; font-size: 12px;
        font-weight: 600; color: #64748b; border-bottom: 1px solid #f1f5f9;
        text-transform: uppercase; letter-spacing: 0.5px;
    }
    tbody td { padding: 13px 16px; font-size: 13px; color: #374151; border-bottom: 1px solid #f8fafc; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover td { background: #f8fafc; }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge-dipinjam { background: #dbeafe; color: #1d4ed8; }
    .badge-terlambat { background: #fee2e2; color: #dc2626; }
    .badge-dikembalikan { background: #d1fae5; color: #065f46; }
    .btn-kembalikan {
        display: flex; align-items: center; gap: 6px;
        padding: 6px 12px; background: #fff; border: 1px solid #d1d5db;
        border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer;
        color: #374151; transition: all 0.15s;
    }
    .btn-kembalikan:hover { background: #f8fafc; border-color: #2563eb; color: #2563eb; }
    .btn-kembalikan svg { width: 14px; height: 14px; }
    .modal-overlay {
        display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4);
        z-index: 200; align-items: center; justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal {
        background: #fff; border-radius: 10px; padding: 24px 28px;
        width: 100%; max-width: 460px; box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    }
    .modal-title { font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 18px; }
    .form-group { margin-bottom: 14px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px; }
    input, select, textarea {
        width: 100%; padding: 8px 11px; border: 1px solid #d1d5db;
        border-radius: 6px; font-size: 13px; color: #1e293b; outline: none; background: #fff;
    }
    input:focus, select:focus { border-color: #2563eb; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
    .btn-cancel { padding: 8px 16px; background: #f1f5f9; color: #475569; border: none; border-radius: 6px; font-size: 13px; cursor: pointer; }
    .btn-save { padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Transaksi</h1>
    <p>Kelola peminjaman dan pengembalian buku</p>
</div>

<div class="top-bar">
    <form method="GET">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="search-bar">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari transaksi...">
        </div>
    </form>
    <button class="btn-primary" onclick="openModal('addModal')">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Peminjaman
    </button>
</div>

<div class="tabs">
    <a href="?tab=aktif" class="tab {{ $tab === 'aktif' ? 'active' : '' }}">Aktif ({{ $countAktif }})</a>
    <a href="?tab=selesai" class="tab {{ $tab === 'selesai' ? 'active' : '' }}">Selesai ({{ $countSelesai }})</a>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Buku</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                @if($tab === 'aktif') <th>Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $p)
            <tr>
                <td><strong>{{ $p->buku->judul_buku }}</strong></td>
                <td>{{ $p->anggota->nama }}</td>
                <td>{{ $p->tgl_pinjam->format('Y-m-d') }}</td>
                <td>{{ $p->tgl_kembali_rencana->format('Y-m-d') }}</td>
                <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                @if($tab === 'aktif')
                <td>
                    <button class="btn-kembalikan" onclick="openKembalikan({{ $p->id }}, '{{ addslashes($p->buku->judul_buku) }}')">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Kembalikan
                    </button>
                </td>
                @endif
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:24px">Tidak ada data transaksi</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-title">Tambah Peminjaman</div>
        <form method="POST" action="{{ route('admin.transaksi.store') }}">
            @csrf
            <div class="form-group">
                <label>Anggota</label>
                <select name="anggota_id" required>
                    <option value="">Pilih anggota</option>
                    @foreach($anggota as $a)
                    <option value="{{ $a->id }}">{{ $a->nama }} ({{ $a->nomor_anggota }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Buku</label>
                <select name="buku_id" required>
                    <option value="">Pilih buku</option>
                    @foreach($buku as $b)
                    <option value="{{ $b->id }}">{{ $b->judul_buku }} (Stok: {{ $b->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tgl Pinjam</label>
                    <input type="date" name="tgl_pinjam" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Tgl Kembali Rencana</label>
                    <input type="date" name="tgl_kembali_rencana" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Kembalikan Modal -->
<div class="modal-overlay" id="kembalikanModal">
    <div class="modal">
        <div class="modal-title">Proses Pengembalian</div>
        <p id="kembalikanInfo" style="font-size:13px;color:#64748b;margin-bottom:16px;"></p>
        <form method="POST" id="kembalikanForm">
            @csrf
            <div class="form-group">
                <label>Tanggal Kembali Aktual</label>
                <input type="date" name="tgl_kembali_aktual" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Kondisi Buku</label>
                <select name="kondisi_buku">
                    <option value="baik">Baik</option>
                    <option value="rusak ringan">Rusak Ringan</option>
                    <option value="rusak berat">Rusak Berat</option>
                </select>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="2" placeholder="Opsional..." style="resize:none"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('kembalikanModal')">Batal</button>
                <button type="submit" class="btn-save">Proses</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function openKembalikan(id, judul) {
    document.getElementById('kembalikanForm').action = '/admin/transaksi/' + id + '/kembalikan';
    document.getElementById('kembalikanInfo').textContent = 'Buku: ' + judul;
    openModal('kembalikanModal');
}
document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', function(e) { if (e.target === this) this.classList.remove('open'); });
});
</script>
@endpush
