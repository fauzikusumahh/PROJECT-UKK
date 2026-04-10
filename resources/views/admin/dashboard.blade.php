@extends('layouts.app')

@push('styles')
<style>
    .page-header { margin-bottom: 24px; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1e293b; }
    .page-header p { font-size: 13px; color: #64748b; margin-top: 2px; }

    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
    .stat-card {
        background: #fff; border-radius: 8px; padding: 18px 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06); display: flex; justify-content: space-between; align-items: flex-start;
    }
    .stat-label { font-size: 12px; color: #64748b; margin-bottom: 8px; }
    .stat-value { font-size: 28px; font-weight: 700; color: #1e293b; }
    .stat-icon { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; }
    .stat-icon svg { width: 22px; height: 22px; }
    .icon-blue { color: #3b82f6; }
    .icon-green { color: #10b981; }
    .icon-yellow { color: #f59e0b; }
    .icon-red { color: #ef4444; }

    .section-title { font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 16px; }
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

    .badge {
        display: inline-block; padding: 3px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
    }
    .badge-dipinjam { background: #dbeafe; color: #1d4ed8; }
    .badge-terlambat { background: #fee2e2; color: #dc2626; }
    .badge-dikembalikan { background: #d1fae5; color: #065f46; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p>Panel Admin Perpustakaan Digital</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Buku</div>
            <div class="stat-value">{{ $totalBuku }}</div>
        </div>
        <div class="stat-icon icon-blue">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Anggota Aktif</div>
            <div class="stat-value">{{ $anggotaAktif }}</div>
        </div>
        <div class="stat-icon icon-green">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Peminjaman Aktif</div>
            <div class="stat-value">{{ $peminjamAktif }}</div>
        </div>
        <div class="stat-icon icon-yellow">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Terlambat</div>
            <div class="stat-value">{{ $terlambat }}</div>
        </div>
        <div class="stat-icon icon-red">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
    </div>
</div>

<div class="section-title">Peminjaman Terbaru</div>
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Buku</th>
                <th>Peminjam</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamTerbaru as $p)
            <tr>
                <td>{{ $p->buku->judul_buku }}</td>
                <td>{{ $p->anggota->nama }}</td>
                <td>{{ $p->tgl_pinjam->format('Y-m-d') }}</td>
                <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:24px">Belum ada peminjaman</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
