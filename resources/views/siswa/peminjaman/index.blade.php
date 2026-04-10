@extends('layouts.app')

@push('styles')
<style>
/* ── Page header ── */
.page-header { margin-bottom: 24px; }
.page-header h1 { font-size: 22px; font-weight: 700; color: #1e293b; }
.page-header p  { font-size: 13px; color: #64748b; margin-top: 2px; }

/* ── Toolbar ── */
.toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 22px; flex-wrap: wrap; }
.search-bar {
    display: flex; align-items: center; gap: 8px;
    border: 1px solid #d1d5db; border-radius: 8px; padding: 9px 14px;
    background: #fff; width: 280px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.search-bar svg { width: 15px; height: 15px; color: #9ca3af; flex-shrink: 0; }
.search-bar input { border: none; outline: none; font-size: 13px; color: #374151; width: 100%; background: transparent; }
.filter-tabs { display: flex; gap: 6px; }
.filter-tab {
    padding: 7px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;
    cursor: pointer; border: 1.5px solid #e5e7eb; background: #fff; color: #64748b;
    text-decoration: none; transition: all 0.15s;
}
.filter-tab:hover, .filter-tab.active { background: #2563eb; color: #fff; border-color: #2563eb; }

/* ── Books grid ── */
.books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 20px; }

/* ── Book card ── */
.book-card {
    background: #fff; border-radius: 12px; overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07); display: flex; flex-direction: column;
    transition: transform 0.2s, box-shadow 0.2s; cursor: default;
}
.book-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }

/* ── Book cover ── */
.book-cover {
    position: relative; height: 170px; display: flex;
    align-items: center; justify-content: center; overflow: hidden;
}
.book-cover-inner {
    width: 100px; height: 140px; border-radius: 4px 8px 8px 4px;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 12px 10px; text-align: center; position: relative;
    box-shadow: -4px 4px 12px rgba(0,0,0,0.25), inset -3px 0 6px rgba(0,0,0,0.15);
}
/* Spine effect */
.book-cover-inner::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0;
    width: 10px; border-radius: 4px 0 0 4px;
    background: rgba(0,0,0,0.2);
}
/* Shine */
.book-cover-inner::after {
    content: ''; position: absolute; top: 0; left: 10px; right: 0; bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.18) 0%, transparent 60%);
    border-radius: 0 8px 8px 0;
}
.book-cover-icon { font-size: 28px; margin-bottom: 8px; position: relative; z-index: 1; }
.book-cover-title {
    font-size: 9px; font-weight: 700; color: rgba(255,255,255,0.95);
    line-height: 1.3; position: relative; z-index: 1;
    display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
}
.book-cover-author {
    font-size: 8px; color: rgba(255,255,255,0.75); margin-top: 4px;
    position: relative; z-index: 1;
}

/* Cover background per jenis */
.cover-teknologi { background: linear-gradient(145deg, #1e40af, #3b82f6); }
.cover-sains     { background: linear-gradient(145deg, #065f46, #10b981); }
.cover-sejarah   { background: linear-gradient(145deg, #92400e, #f59e0b); }
.cover-sastra    { background: linear-gradient(145deg, #6b21a8, #a855f7); }
.cover-matematika{ background: linear-gradient(145deg, #be123c, #f43f5e); }
.cover-agama     { background: linear-gradient(145deg, #0f766e, #14b8a6); }
.cover-default   { background: linear-gradient(145deg, #374151, #6b7280); }

/* Stok badge di cover */
.stok-badge {
    position: absolute; top: 10px; right: 10px;
    background: rgba(255,255,255,0.92); border-radius: 20px;
    padding: 3px 9px; font-size: 11px; font-weight: 700; color: #1e293b;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
}
.stok-badge.habis { background: #fee2e2; color: #dc2626; }

/* Habis overlay */
.cover-overlay {
    position: absolute; inset: 0; background: rgba(0,0,0,0.45);
    display: flex; align-items: center; justify-content: center;
}
.cover-overlay span {
    background: #dc2626; color: #fff; font-size: 11px; font-weight: 700;
    padding: 4px 12px; border-radius: 20px; letter-spacing: 0.5px;
    transform: rotate(-15deg);
}

/* ── Book info ── */
.book-info { padding: 14px 14px 12px; flex: 1; display: flex; flex-direction: column; }
.book-title {
    font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 3px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    line-height: 1.4;
}
.book-author { font-size: 11px; color: #64748b; margin-bottom: 2px; }
.book-publisher { font-size: 11px; color: #94a3b8; margin-bottom: 10px; }

.book-tags { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 12px; }
.badge {
    display: inline-block; padding: 2px 8px; border-radius: 20px;
    font-size: 10px; font-weight: 700; letter-spacing: 0.3px;
}
.badge-teknologi  { background: #dbeafe; color: #1d4ed8; }
.badge-sains      { background: #d1fae5; color: #065f46; }
.badge-sejarah    { background: #fef3c7; color: #92400e; }
.badge-sastra     { background: #f3e8ff; color: #7e22ce; }
.badge-matematika { background: #ffe4e6; color: #be123c; }
.badge-agama      { background: #ccfbf1; color: #0f766e; }
.badge-default    { background: #f1f5f9; color: #475569; }

.book-year { font-size: 11px; color: #94a3b8; }

/* ── Divider ── */
.book-divider { height: 1px; background: #f1f5f9; margin: 0 14px; }

/* ── Book footer ── */
.book-footer { padding: 12px 14px; }
.btn-pinjam {
    width: 100%; padding: 9px; background: #2563eb; color: #fff;
    border: none; border-radius: 8px; font-size: 13px; font-weight: 600;
    cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 7px;
    transition: background 0.15s; letter-spacing: 0.2px;
}
.btn-pinjam:hover { background: #1d4ed8; }
.btn-pinjam:disabled { background: #cbd5e1; color: #94a3b8; cursor: not-allowed; }
.btn-pinjam svg { width: 14px; height: 14px; }

/* ── Empty state ── */
.empty-state {
    grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #94a3b8;
}
.empty-state svg { width: 48px; height: 48px; margin-bottom: 12px; color: #cbd5e1; }
.empty-state p { font-size: 14px; }

/* ══════════════════════════════
   MODAL
══════════════════════════════ */
.modal-overlay {
    display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5);
    z-index: 200; align-items: center; justify-content: center; padding: 16px;
}
.modal-overlay.open { display: flex; }
.modal {
    background: #fff; border-radius: 14px; width: 100%; max-width: 420px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2); overflow: hidden;
}
/* Modal header */
.modal-header {
    padding: 20px 22px 16px; border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: flex-start; gap: 14px;
}
.modal-cover {
    width: 52px; height: 70px; border-radius: 3px 6px 6px 3px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 22px;
    box-shadow: -2px 2px 6px rgba(0,0,0,0.2);
}
.modal-header-text { flex: 1; min-width: 0; }
.modal-title { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 3px; }
.modal-subtitle { font-size: 12px; color: #64748b; }
/* Modal body */
.modal-body { padding: 18px 22px; }
.durasi-label { font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 10px; }
.durasi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 14px; }
.durasi-option input[type="radio"] { display: none; }
.durasi-option label {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 10px 4px; border: 2px solid #e5e7eb; border-radius: 10px;
    cursor: pointer; transition: all 0.15s; text-align: center;
}
.durasi-option label .hari { font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1; }
.durasi-option label .teks { font-size: 10px; color: #94a3b8; margin-top: 2px; font-weight: 500; }
.durasi-option input[type="radio"]:checked + label { border-color: #2563eb; background: #eff6ff; }
.durasi-option input[type="radio"]:checked + label .hari { color: #2563eb; }
.durasi-option input[type="radio"]:checked + label .teks { color: #93c5fd; }

.custom-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
.custom-wrap label { font-size: 12px; color: #64748b; white-space: nowrap; }
.custom-wrap input {
    width: 72px; padding: 7px 10px; border: 1.5px solid #d1d5db;
    border-radius: 8px; font-size: 15px; font-weight: 700; color: #1e293b;
    text-align: center; outline: none; transition: border-color 0.15s;
}
.custom-wrap input:focus { border-color: #2563eb; }
.custom-wrap span { font-size: 13px; color: #64748b; }

.info-box {
    background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px;
    padding: 11px 14px; font-size: 12px; color: #0369a1;
    display: flex; align-items: center; gap: 8px; margin-bottom: 4px;
}
.info-box svg { width: 15px; height: 15px; flex-shrink: 0; }
.denda-info { font-size: 11px; color: #94a3b8; margin-top: 6px; display: flex; align-items: center; gap: 5px; }
.denda-info svg { width: 12px; height: 12px; color: #f59e0b; }

/* Modal footer */
.modal-footer {
    padding: 14px 22px 18px; display: flex; gap: 10px; justify-content: flex-end;
    border-top: 1px solid #f1f5f9;
}
.btn-cancel {
    padding: 9px 18px; background: #f1f5f9; color: #475569;
    border: none; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer;
}
.btn-cancel:hover { background: #e2e8f0; }
.btn-confirm {
    padding: 9px 20px; background: #2563eb; color: #fff;
    border: none; border-radius: 8px; font-size: 13px; font-weight: 700;
    cursor: pointer; display: flex; align-items: center; gap: 7px; transition: background 0.15s;
}
.btn-confirm:hover { background: #1d4ed8; }
.btn-confirm svg { width: 14px; height: 14px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Peminjaman Buku</h1>
    <p>Pilih buku yang ingin dipinjam</p>
</div>

<div class="toolbar">
    <form method="GET" style="display:contents">
        <div class="search-bar">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau pengarang...">
        </div>
        @if(request('jenis'))
            <input type="hidden" name="jenis" value="{{ request('jenis') }}">
        @endif
    </form>
    <div class="filter-tabs">
        <a href="?" class="filter-tab {{ !request('jenis') ? 'active' : '' }}">Semua</a>
        @foreach($jenisList as $j)
        <a href="?jenis={{ urlencode($j) }}{{ request('search') ? '&search='.request('search') : '' }}"
           class="filter-tab {{ request('jenis') === $j ? 'active' : '' }}">{{ $j }}</a>
        @endforeach
    </div>
</div>

<div class="books-grid">
    @forelse($buku as $b)
    @php
        $jenis   = strtolower($b->jenis_buku);
        $coverCls = match(true) {
            str_contains($jenis,'teknologi') || str_contains($jenis,'komputer') || str_contains($jenis,'pemrograman') => 'cover-teknologi',
            str_contains($jenis,'sains')     || str_contains($jenis,'fisika')   || str_contains($jenis,'kimia')       => 'cover-sains',
            str_contains($jenis,'sejarah')                                                                             => 'cover-sejarah',
            str_contains($jenis,'sastra')    || str_contains($jenis,'bahasa')                                         => 'cover-sastra',
            str_contains($jenis,'matematika')|| str_contains($jenis,'math')                                           => 'cover-matematika',
            str_contains($jenis,'agama')     || str_contains($jenis,'islam')                                          => 'cover-agama',
            default                                                                                                    => 'cover-default',
        };
        $badgeCls = match(true) {
            str_contains($jenis,'teknologi') || str_contains($jenis,'komputer') => 'badge-teknologi',
            str_contains($jenis,'sains')     || str_contains($jenis,'fisika')   => 'badge-sains',
            str_contains($jenis,'sejarah')                                       => 'badge-sejarah',
            str_contains($jenis,'sastra')    || str_contains($jenis,'bahasa')   => 'badge-sastra',
            str_contains($jenis,'matematika')                                    => 'badge-matematika',
            str_contains($jenis,'agama')                                         => 'badge-agama',
            default                                                              => 'badge-default',
        };
        $icon = match(true) {
            str_contains($jenis,'teknologi') || str_contains($jenis,'komputer') => '💻',
            str_contains($jenis,'sains')     || str_contains($jenis,'fisika')   => '🔬',
            str_contains($jenis,'sejarah')                                       => '🏛️',
            str_contains($jenis,'sastra')    || str_contains($jenis,'bahasa')   => '✍️',
            str_contains($jenis,'matematika')                                    => '📐',
            str_contains($jenis,'agama')                                         => '📖',
            default                                                              => '📚',
        };
    @endphp
    <div class="book-card">
        <!-- Cover -->
        <div class="book-cover">
            <div class="book-cover-inner {{ $coverCls }}">
                <div class="book-cover-icon">{{ $icon }}</div>
                <div class="book-cover-title">{{ $b->judul_buku }}</div>
                <div class="book-cover-author">{{ $b->pengarang }}</div>
            </div>
            <div class="stok-badge {{ $b->stok < 1 ? 'habis' : '' }}">
                {{ $b->stok < 1 ? 'Habis' : 'Stok: '.$b->stok }}
            </div>
            @if($b->stok < 1)
            <div class="cover-overlay"><span>TIDAK TERSEDIA</span></div>
            @endif
        </div>

        <!-- Info -->
        <div class="book-info">
            <div class="book-title">{{ $b->judul_buku }}</div>
            <div class="book-author">{{ $b->pengarang }}</div>
            <div class="book-publisher">{{ $b->penerbit }}</div>
            <div class="book-tags">
                <span class="badge {{ $badgeCls }}">{{ $b->jenis_buku }}</span>
                <span class="book-year">{{ $b->tahun_terbit }}</span>
            </div>
        </div>

        <div class="book-divider"></div>

        <!-- Footer -->
        <div class="book-footer">
            @if($b->stok > 0)
            <button type="button" class="btn-pinjam"
                onclick="openPinjam({{ $b->id }}, '{{ addslashes($b->judul_buku) }}', '{{ addslashes($b->pengarang) }}', '{{ $coverCls }}', '{{ $icon }}')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Pinjam Buku
            </button>
            @else
            <button type="button" class="btn-pinjam" disabled>Stok Habis</button>
            @endif
        </div>
    </div>
    @empty
    <div class="empty-state">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p>Tidak ada buku yang ditemukan</p>
    </div>
    @endforelse
</div>

{{-- ══ MODAL PINJAM ══ --}}
<div class="modal-overlay" id="pinjamModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-cover" id="modalCover"></div>
            <div class="modal-header-text">
                <div class="modal-title" id="modalBukuJudul"></div>
                <div class="modal-subtitle" id="modalBukuAuthor"></div>
            </div>
        </div>

        <div class="modal-body">
            <form method="POST" action="{{ route('siswa.peminjaman.pinjam') }}" id="pinjamForm">
                @csrf
                <input type="hidden" name="buku_id" id="modalBukuId">

                <div class="durasi-label">Pilih Lama Peminjaman</div>
                <div class="durasi-grid">
                    <div class="durasi-option">
                        <input type="radio" name="lama_pinjam" id="d3" value="3">
                        <label for="d3"><span class="hari">3</span><span class="teks">hari</span></label>
                    </div>
                    <div class="durasi-option">
                        <input type="radio" name="lama_pinjam" id="d7" value="7" checked>
                        <label for="d7"><span class="hari">7</span><span class="teks">hari</span></label>
                    </div>
                    <div class="durasi-option">
                        <input type="radio" name="lama_pinjam" id="d14" value="14">
                        <label for="d14"><span class="hari">14</span><span class="teks">hari</span></label>
                    </div>
                    <div class="durasi-option">
                        <input type="radio" name="lama_pinjam" id="d30" value="30">
                        <label for="d30"><span class="hari">30</span><span class="teks">hari</span></label>
                    </div>
                </div>

                <div class="custom-wrap">
                    <label>Atau ketik sendiri:</label>
                    <input type="number" id="customHari" min="1" max="30" placeholder="—">
                    <span>hari (maks. 30)</span>
                </div>

                <div class="info-box">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span id="infoKembaliText">Batas kembali: —</span>
                </div>
                <div class="denda-info">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Denda keterlambatan Rp 1.000 / hari
                </div>
            </form>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
            <button type="button" class="btn-confirm" onclick="document.getElementById('pinjamForm').submit()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Pinjam Sekarang
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const today = new Date();

function addDays(n) {
    const d = new Date(today);
    d.setDate(d.getDate() + n);
    return d;
}
function fmt(date) {
    return date.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
}
function updateInfo() {
    let hari = 7;
    document.querySelectorAll('input[name="lama_pinjam"]').forEach(r => { if (r.checked) hari = +r.value; });
    const cv = document.getElementById('customHari').value;
    if (cv) hari = +cv;
    document.getElementById('infoKembaliText').textContent = 'Batas kembali: ' + fmt(addDays(hari)) + ' (' + hari + ' hari)';
}

document.querySelectorAll('input[name="lama_pinjam"]').forEach(r => {
    r.addEventListener('change', () => { document.getElementById('customHari').value = ''; updateInfo(); });
});
document.getElementById('customHari').addEventListener('input', function() {
    if (this.value) {
        const val = Math.min(Math.max(+this.value || 1, 1), 30);
        document.querySelectorAll('input[name="lama_pinjam"]').forEach(r => { r.checked = +r.value === val; });
    }
    updateInfo();
});

document.getElementById('pinjamForm').addEventListener('submit', function(e) {
    const anyChecked = [...document.querySelectorAll('input[name="lama_pinjam"]')].some(r => r.checked);
    const cv = document.getElementById('customHari').value;
    if (!anyChecked && !cv) { e.preventDefault(); alert('Pilih lama peminjaman terlebih dahulu.'); return; }
    if (!anyChecked && cv) {
        const h = document.createElement('input');
        h.type = 'hidden'; h.name = 'lama_pinjam';
        h.value = Math.min(Math.max(+cv, 1), 30);
        this.appendChild(h);
    }
});

function openPinjam(id, judul, author, coverCls, icon) {
    document.getElementById('modalBukuId').value = id;
    document.getElementById('modalBukuJudul').textContent = judul;
    document.getElementById('modalBukuAuthor').textContent = author;
    // Set cover mini di modal
    const mc = document.getElementById('modalCover');
    mc.className = 'modal-cover ' + coverCls;
    mc.textContent = icon;
    // Reset durasi
    document.getElementById('customHari').value = '';
    document.querySelectorAll('input[name="lama_pinjam"]').forEach(r => { r.checked = r.value === '7'; });
    updateInfo();
    document.getElementById('pinjamModal').classList.add('open');
}
function closeModal() { document.getElementById('pinjamModal').classList.remove('open'); }
document.getElementById('pinjamModal').addEventListener('click', function(e) { if (e.target === this) closeModal(); });

updateInfo();
</script>
@endpush
