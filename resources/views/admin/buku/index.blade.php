@extends('layouts.app')

@push('styles')
<style>
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
    .page-header-left h1 { font-size: 22px; font-weight: 700; color: #1e293b; }
    .page-header-left p { font-size: 13px; color: #64748b; margin-top: 2px; }
    .btn-primary {
        padding: 9px 16px; background: #2563eb; color: #fff; border: none;
        border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
        display: flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.15s;
    }
    .btn-primary:hover { background: #1d4ed8; }
    .search-bar {
        display: flex; align-items: center; gap: 8px;
        border: 1px solid #d1d5db; border-radius: 6px; padding: 8px 12px;
        background: #fff; width: 260px; margin-bottom: 20px;
    }
    .search-bar svg { width: 15px; height: 15px; color: #9ca3af; flex-shrink: 0; }
    .search-bar input { border: none; outline: none; font-size: 13px; color: #374151; width: 100%; }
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
    .badge-teknologi { background: #dbeafe; color: #1d4ed8; }
    .badge-sains { background: #d1fae5; color: #065f46; }
    .badge-sejarah { background: #fef3c7; color: #92400e; }
    .badge-default { background: #f1f5f9; color: #475569; }
    .action-btns { display: flex; gap: 8px; }
    .btn-icon { background: none; border: none; cursor: pointer; padding: 4px; border-radius: 4px; }
    .btn-icon:hover { background: #f1f5f9; }
    .btn-icon.edit svg { color: #64748b; }
    .btn-icon.del svg { color: #ef4444; }
    .btn-icon svg { width: 16px; height: 16px; }

    /* Modal */
    .modal-overlay {
        display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4);
        z-index: 200; align-items: center; justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal {
        background: #fff; border-radius: 10px; padding: 24px 28px;
        width: 100%; max-width: 440px; box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    }
    .modal-title { font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 18px; }
    .form-group { margin-bottom: 14px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px; }
    input, select {
        width: 100%; padding: 8px 11px; border: 1px solid #d1d5db;
        border-radius: 6px; font-size: 13px; color: #1e293b; outline: none;
    }
    input:focus, select:focus { border-color: #2563eb; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
    .btn-cancel {
        padding: 8px 16px; background: #f1f5f9; color: #475569;
        border: none; border-radius: 6px; font-size: 13px; cursor: pointer;
    }
    .btn-save {
        padding: 8px 16px; background: #2563eb; color: #fff;
        border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Kelola Buku</h1>
        <p>Kelola data buku perpustakaan</p>
    </div>
    <button class="btn-primary" onclick="openModal('addModal')">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Buku
    </button>
</div>

<form method="GET">
    <div class="search-bar">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku...">
    </div>
</form>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Stok</th>
                <th>Jenis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($buku as $b)
            <tr>
                <td><strong>{{ $b->judul_buku }}</strong></td>
                <td>{{ $b->pengarang }}</td>
                <td>{{ $b->penerbit }}</td>
                <td>{{ $b->stok }}</td>
                <td>
                    @php
                        $jenis = strtolower($b->jenis_buku);
                        $cls = in_array($jenis, ['teknologi','sains','sejarah']) ? 'badge-'.$jenis : 'badge-default';
                    @endphp
                    <span class="badge {{ $cls }}">{{ $b->jenis_buku }}</span>
                </td>
                <td>
                    <div class="action-btns">
                        <button class="btn-icon edit" onclick="openEdit({{ $b->id }}, '{{ addslashes($b->judul_buku) }}', '{{ addslashes($b->pengarang) }}', '{{ addslashes($b->penerbit) }}', '{{ $b->tahun_terbit }}', '{{ addslashes($b->jenis_buku) }}', {{ $b->stok }})">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <form method="POST" action="{{ route('admin.buku.destroy', $b) }}" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-icon del">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:24px">Tidak ada data buku</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-title">Tambah Buku</div>
        <form method="POST" action="{{ route('admin.buku.store') }}">
            @csrf
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku" required placeholder="Judul buku">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang" required placeholder="Nama pengarang">
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" required placeholder="Nama penerbit">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" required placeholder="2024" min="1900" max="{{ date('Y') }}">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required placeholder="0" min="0">
                </div>
            </div>
            <div class="form-group">
                <label>Jenis Buku</label>
                <input type="text" name="jenis_buku" required placeholder="Teknologi, Sains, dll">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-title">Edit Buku</div>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku" id="edit_judul" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang" id="edit_pengarang" required>
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" id="edit_penerbit" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="edit_tahun" required min="1900" max="{{ date('Y') }}">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" id="edit_stok" required min="0">
                </div>
            </div>
            <div class="form-group">
                <label>Jenis Buku</label>
                <input type="text" name="jenis_buku" id="edit_jenis" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function openEdit(id, judul, pengarang, penerbit, tahun, jenis, stok) {
    document.getElementById('editForm').action = '/admin/buku/' + id;
    document.getElementById('edit_judul').value = judul;
    document.getElementById('edit_pengarang').value = pengarang;
    document.getElementById('edit_penerbit').value = penerbit;
    document.getElementById('edit_tahun').value = tahun;
    document.getElementById('edit_jenis').value = jenis;
    document.getElementById('edit_stok').value = stok;
    openModal('editModal');
}
document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', function(e) { if (e.target === this) this.classList.remove('open'); });
});
</script>
@endpush
