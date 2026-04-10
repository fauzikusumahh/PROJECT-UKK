@extends('layouts.app')

@push('styles')
<style>
/* ── Header ── */
.page-header { margin-bottom: 22px; }
.page-header h1 { font-size: 22px; font-weight: 700; color: #1e293b; }
.page-header p  { font-size: 13px; color: #64748b; margin-top: 2px; }

/* ── Summary cards ── */
.summary-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 24px; }
.sum-card {
    background: #fff; border-radius: 10px; padding: 16px 18px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    display: flex; justify-content: space-between; align-items: flex-start;
}
.sum-card.red   { border-left: 4px solid #ef4444; }
.sum-card.amber { border-left: 4px solid #f59e0b; }
.sum-card.green { border-left: 4px solid #10b981; }
.sum-card.blue  { border-left: 4px solid #3b82f6; }
.sum-label { font-size: 11px; color: #64748b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.4px; }
.sum-value { font-size: 22px; font-weight: 800; color: #1e293b; }
.sum-value.red   { color: #dc2626; }
.sum-value.amber { color: #d97706; }
.sum-value.green { color: #059669; }
.sum-icon { width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
.sum-icon svg { width: 18px; height: 18px; }
.sum-icon.red   { background: #fee2e2; color: #dc2626; }
.sum-icon.amber { background: #fef3c7; color: #d97706; }
.sum-icon.green { background: #d1fae5; color: #059669; }
.sum-icon.blue  { background: #dbeafe; color: #2563eb; }

/* ── Toolbar ── */
.toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
.search-bar {
    display: flex; align-items: center; gap: 8px;
    border: 1px solid #d1d5db; border-radius: 8px; padding: 8px 13px;
    background: #fff; width: 260px;
}
.search-bar svg { width: 14px; height: 14px; color: #9ca3af; flex-shrink: 0; }
.search-bar input { border: none; outline: none; font-size: 13px; color: #374151; width: 100%; }

/* ── Tabs ── */
.tabs { display: flex; gap: 4px; }
.tab {
    padding: 7px 16px; border-radius: 6px; font-size: 13px; font-weight: 500;
    cursor: pointer; text-decoration: none; color: #64748b; background: #f1f5f9;
    border: none; transition: all 0.15s; display: flex; align-items: center; gap: 6px;
}
.tab.active { background: #2563eb; color: #fff; }
.tab-badge {
    background: #ef4444; color: #fff; font-size: 10px; font-weight: 700;
    padding: 1px 6px; border-radius: 20px;
}
.tab.active .tab-badge { background: rgba(255,255,255,0.3); }

/* ── Table ── */
.table-card { background: #fff; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); overflow: hidden; }
table { width: 100%; border-collapse: collapse; }
thead th {
    padding: 11px 14px; text-align: left; font-size: 11px; font-weight: 700;
    color: #64748b; border-bottom: 1px solid #f1f5f9;
    text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa;
}
tbody td { padding: 13px 14px; font-size: 13px; color: #374151; border-bottom: 1px solid #f8fafc; vertical-align: top; }
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover td { background: #fafafa; }
tbody tr.row-aktif td { background: #fff9f9; }

/* ── Siswa info cell ── */
.siswa-name { font-weight: 700; color: #1e293b; font-size: 13px; }
.siswa-meta { font-size: 11px; color: #64748b; margin-top: 2px; }
.siswa-badge {
    display: inline-block; margin-top: 4px; padding: 2px 8px;
    background: #f1f5f9; color: #475569; border-radius: 20px; font-size: 10px; font-weight: 600;
}

/* ── Denda chip ── */
.denda-chip {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700;
}
.denda-chip.besar { background: #fee2e2; color: #dc2626; }
.denda-chip.kecil { background: #fef3c7; color: #d97706; }

/* ── Hari terlambat ── */
.hari-chip {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700;
}
.hari-chip.banyak { background: #fee2e2; color: #dc2626; }
.hari-chip.sedikit { background: #fef3c7; color: #d97706; }

/* ── Status chip ── */
.status-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;
}
.status-chip.belum { background: #fee2e2; color: #dc2626; }
.status-chip.sudah { background: #d1fae5; color: #065f46; }
.status-chip svg   { width: 11px; height: 11px; }

/* ── Keterangan ── */
.ket-text { font-size: 12px; color: #64748b; max-width: 160px; }
.kondisi-chip {
    display: inline-block; padding: 2px 8px; border-radius: 20px;
    font-size: 10px; font-weight: 600; margin-bottom: 4px;
}
.kondisi-baik   { background: #d1fae5; color: #065f46; }
.kondisi-rusak  { background: #fee2e2; color: #dc2626; }
.kondisi-sedang { background: #fef3c7; color: #92400e; }

/* ── Empty ── */
.empty-state { padding: 50px 20px; text-align: center; }
.empty-state svg { width: 44px; height: 44px; color: #cbd5e1; margin-bottom: 10px; }
.empty-state p { font-size: 14px; color: #94a3b8; }

/* ── Export btn ── */
.btn-export {
    display: flex; align-items: center; gap: 6px;
    padding: 8px 14px; background: #fff; border: 1px solid #d1d5db;
    border-radius: 8px; font-size: 13px; font-weight: 500; color: #374151;
    cursor: pointer; text-decoration: none; transition: all 0.15s; margin-left: auto;
}
.btn-export:hover { background: #f8fafc; border-color: #2563eb; color: #2563eb; }
.btn-export svg { width: 14px; height: 14px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Laporan Denda</h1>
    <p>Daftar siswa yang terlambat mengembalikan buku dan terkena denda</p>
</div>

{{-- ── Summary ── --}}
<div class="summary-grid">
    <div class="sum-card red">
        <div>
            <div class="sum-label">Belum Dikembalikan</div>
            <div class="sum-value red">{{ $totalAktif }}</div>
            <div style="font-size:11px;color:#ef4444;margin-top:2px">siswa terlambat aktif</div>
        </div>
        <div class="sum-icon red">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>
    <div class="sum-card amber">
        <div>
            <div class="sum-label">Denda Berjalan</div>
            <div class="sum-value amber">Rp {{ number_format($dendaAktif,0,',','.') }}</div>
            <div style="font-size:11px;color:#d97706;margin-top:2px">belum dibayar</div>
        </div>
        <div class="sum-icon amber">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
    </div>
    <div class="sum-card green">
        <div>
            <div class="sum-label">Sudah Dikembalikan</div>
            <div class="sum-value green">{{ $totalSelesai }}</div>
            <div style="font-size:11px;color:#059669;margin-top:2px">transaksi selesai</div>
        </div>
        <div class="sum-icon green">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>
    <div class="sum-card blue">
        <div>
            <div class="sum-label">Total Denda Terkumpul</div>
            <div class="sum-value" style="color:#2563eb">Rp {{ number_format($totalDenda,0,',','.') }}</div>
            <div style="font-size:11px;color:#3b82f6;margin-top:2px">sudah dibayar</div>
        </div>
        <div class="sum-icon blue">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
        </div>
    </div>
</div>

{{-- ── Toolbar ── --}}
<div class="toolbar">
    <div class="tabs">
        <a href="?tab=aktif" class="tab {{ $tab === 'aktif' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Terlambat Aktif
            @if($totalAktif > 0)
            <span class="tab-badge">{{ $totalAktif }}</span>
            @endif
        </a>
        <a href="?tab=selesai" class="tab {{ $tab === 'selesai' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Riwayat Denda
        </a>
    </div>

    <form method="GET" style="display:contents">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="search-bar">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIS siswa...">
        </div>
    </form>
</div>

{{-- ── Table ── --}}
<div class="table-card">
    @if($data->isEmpty())
    <div class="empty-state">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p>{{ $tab === 'aktif' ? 'Tidak ada siswa yang terlambat saat ini' : 'Belum ada riwayat denda' }}</p>
    </div>
    @else
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Siswa</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                @if($tab === 'selesai') <th>Tgl Dikembalikan</th> @endif
                <th>Terlambat</th>
                <th>Denda</th>
                <th>Keterangan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr class="{{ $row->status === 'belum_kembali' ? 'row-aktif' : '' }}">
                <td style="color:#94a3b8;font-size:12px">{{ $i + 1 }}</td>

                {{-- Siswa --}}
                <td>
                    <div class="siswa-name">{{ $row->nama }}</div>
                    <div class="siswa-meta">NIS: {{ $row->nis }}</div>
                    <div class="siswa-meta">Kelas: {{ $row->kelas }}</div>
                    <span class="siswa-badge">{{ $row->nomor_anggota }}</span>
                </td>

                {{-- Buku --}}
                <td>
                    <div style="font-weight:600;color:#1e293b;font-size:13px">{{ $row->judul_buku }}</div>
                </td>

                {{-- Tgl pinjam --}}
                <td style="font-size:12px;color:#64748b">{{ $row->tgl_pinjam->format('d/m/Y') }}</td>

                {{-- Batas kembali --}}
                <td style="font-size:12px;color:#dc2626;font-weight:600">
                    {{ $row->tgl_batas->format('d/m/Y') }}
                </td>

                {{-- Tgl dikembalikan (tab selesai) --}}
                @if($tab === 'selesai')
                <td style="font-size:12px;color:#059669;font-weight:600">
                    {{ $row->tgl_kembali ? $row->tgl_kembali->format('d/m/Y') : '-' }}
                </td>
                @endif

                {{-- Hari terlambat --}}
                <td>
                    <span class="hari-chip {{ $row->hari_terlambat > 7 ? 'banyak' : 'sedikit' }}">
                        {{ $row->hari_terlambat }} hari
                    </span>
                </td>

                {{-- Denda --}}
                <td>
                    <span class="denda-chip {{ $row->denda >= 10000 ? 'besar' : 'kecil' }}">
                        Rp {{ number_format($row->denda, 0, ',', '.') }}
                    </span>
                </td>

                {{-- Keterangan --}}
                <td>
                    @if($tab === 'selesai')
                        @php
                            $k = strtolower($row->kondisi_buku);
                            $kCls = str_contains($k,'baik') ? 'kondisi-baik' : (str_contains($k,'berat') ? 'kondisi-rusak' : 'kondisi-sedang');
                        @endphp
                        <span class="kondisi-chip {{ $kCls }}">{{ ucfirst($row->kondisi_buku) }}</span>
                        <div class="ket-text">{{ $row->keterangan }}</div>
                    @else
                        <div class="ket-text" style="color:#dc2626">{{ $row->keterangan }}</div>
                    @endif
                </td>

                {{-- Status --}}
                <td>
                    @if($row->status === 'belum_kembali')
                    <span class="status-chip belum">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Belum Kembali
                    </span>
                    @else
                    <span class="status-chip sudah">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Sudah Kembali
                    </span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer total --}}
    <div style="padding:12px 16px;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;align-items:center;gap:16px;background:#fafafa">
        <span style="font-size:12px;color:#64748b">Total {{ $data->count() }} data</span>
        <span style="font-size:13px;font-weight:700;color:{{ $tab==='aktif' ? '#dc2626' : '#059669' }}">
            Total Denda:
            Rp {{ number_format($data->sum('denda'), 0, ',', '.') }}
        </span>
    </div>
    @endif
</div>
@endsection
