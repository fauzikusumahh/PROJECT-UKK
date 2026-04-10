@extends('layouts.app')

@push('styles')
<style>
    .page-header { margin-bottom: 20px; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1e293b; }
    .page-header p  { font-size: 13px; color: #64748b; margin-top: 2px; }

    .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card {
        background: #fff; border-radius: 10px; padding: 18px 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06); display: flex; justify-content: space-between; align-items: flex-start;
    }
    .stat-card.danger { border-left: 4px solid #ef4444; }
    .stat-label { font-size: 12px; color: #64748b; margin-bottom: 8px; }
    .stat-value { font-size: 28px; font-weight: 700; color: #1e293b; }
    .stat-value.red { color: #dc2626; }
    .stat-icon { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; }
    .stat-icon svg { width: 22px; height: 22px; }
    .icon-blue  { color: #3b82f6; }
    .icon-red   { color: #ef4444; }
    .icon-green { color: #10b981; }

    .section-title { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 14px; }
    .table-card { background: #fff; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); overflow: hidden; margin-bottom: 24px; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
        padding: 11px 16px; text-align: left; font-size: 11px;
        font-weight: 700; color: #64748b; border-bottom: 1px solid #f1f5f9;
        text-transform: uppercase; letter-spacing: 0.5px;
    }
    tbody td { padding: 13px 16px; font-size: 13px; color: #374151; border-bottom: 1px solid #f8fafc; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr.row-terlambat td { background: #fff5f5; }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge-dipinjam    { background: #dbeafe; color: #1d4ed8; }
    .badge-terlambat   { background: #fee2e2; color: #dc2626; }
    .badge-dikembalikan{ background: #d1fae5; color: #065f46; }
    .empty-row td { text-align: center; color: #94a3b8; padding: 28px; }

    /* Denda row info */
    .denda-row { font-size: 11px; color: #dc2626; font-weight: 600; margin-top: 2px; }

    /* Terlambat table */
    .terlambat-card {
        background: #fff; border-radius: 10px; overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06); border: 1.5px solid #fca5a5;
    }
    .terlambat-header {
        background: linear-gradient(135deg, #fef2f2, #fff5f5);
        padding: 14px 18px; display: flex; align-items: center; gap: 10px;
        border-bottom: 1px solid #fecaca;
    }
    .terlambat-header svg { width: 20px; height: 20px; color: #dc2626; }
    .terlambat-header span { font-size: 14px; font-weight: 700; color: #991b1b; }
    .terlambat-header .sub { font-size: 12px; color: #ef4444; margin-left: auto; font-weight: 600; }
    .denda-chip {
        display: inline-flex; align-items: center; gap: 4px;
        background: #fee2e2; color: #dc2626; border-radius: 6px;
        padding: 4px 10px; font-size: 12px; font-weight: 700;
    }
    .btn-kembalikan-sm {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; background: #dc2626; color: #fff;
        border: none; border-radius: 6px; font-size: 12px; font-weight: 600;
        cursor: pointer; text-decoration: none; transition: background 0.15s;
    }
    .btn-kembalikan-sm:hover { background: #b91c1c; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p>Dashboard Siswa</p>
</div>

{{-- ── Banner denda jika ada yang terlambat ── --}}
@if($terlambatDetail->count() > 0)
<div class="denda-banner">
    <div class="denda-banner-icon">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
    </div>
    <div class="denda-banner-body">
        <div class="denda-banner-title">⚠️ Anda memiliki {{ $terlambatDetail->count() }} buku terlambat dikembalikan!</div>
        <ul class="denda-banner-list">
            @foreach($terlambatDetail as $t)
            @php $hari = \Carbon\Carbon::today()->diffInDays($t->tgl_kembali_rencana); $denda = $hari * 1000; @endphp
            <li>{{ $t->buku->judul_buku }} — <strong>{{ $hari }} hari terlambat</strong>, denda <strong>Rp {{ number_format($denda,0,',','.') }}</strong></li>
            @endforeach
        </ul>
        <a href="{{ route('siswa.pengembalian.index') }}" class="denda-banner-action">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="13" height="13"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
            Kembalikan Sekarang
        </a>
    </div>
</div>
@endif

{{-- ── Stats ── --}}
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Buku Dipinjam</div>
            <div class="stat-value">{{ $bukuDipinjam }}</div>
        </div>
        <div class="stat-icon icon-blue">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
    </div>
    <div class="stat-card {{ $terlambat > 0 ? 'danger' : '' }}">
        <div>
            <div class="stat-label">Terlambat</div>
            <div class="stat-value {{ $terlambat > 0 ? 'red' : '' }}">{{ $terlambat }}</div>
        </div>
        <div class="stat-icon icon-red">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Koleksi Buku</div>
            <div class="stat-value">{{ $koleksiBuku }}</div>
        </div>
        <div class="stat-icon icon-green">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
        </div>
    </div>
</div>

{{-- ── Daftar terlambat ── --}}
@if($terlambatDetail->count() > 0)
<div class="section-title">Daftar Buku Terlambat</div>
<div class="terlambat-card" style="margin-bottom:24px">
    <div class="terlambat-header">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>Buku Terlambat Dikembalikan</span>
        <span class="sub">Total denda: Rp {{ number_format($totalDenda,0,',','.') }}</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Buku</th>
                <th>Batas Kembali</th>
                <th>Terlambat</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($terlambatDetail as $t)
            @php
                $hari  = \Carbon\Carbon::today()->diffInDays($t->tgl_kembali_rencana);
                $denda = $hari * 1000;
            @endphp
            <tr>
                <td><strong>{{ $t->buku->judul_buku }}</strong><br><span style="font-size:11px;color:#94a3b8">{{ $t->buku->pengarang }}</span></td>
                <td style="color:#dc2626;font-weight:600">{{ $t->tgl_kembali_rencana->format('d/m/Y') }}</td>
                <td><span class="badge badge-terlambat">{{ $hari }} hari</span></td>
                <td><span class="denda-chip">Rp {{ number_format($denda,0,',','.') }}</span></td>
                <td>
                    <form method="POST" action="{{ route('siswa.pengembalian.kembalikan', $t) }}" onsubmit="return confirm('Kembalikan buku ini? Denda Rp {{ number_format($denda,0,',','.') }} akan dikenakan.')">
                        @csrf
                        <button type="submit" class="btn-kembalikan-sm">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="12" height="12"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                            Kembalikan
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- ── Riwayat peminjaman ── --}}
<div class="section-title">Peminjaman Terbaru</div>
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamTerbaru as $p)
            <tr class="{{ $p->status === 'terlambat' ? 'row-terlambat' : '' }}">
                <td>
                    <strong>{{ $p->buku->judul_buku }}</strong>
                    @if($p->status === 'terlambat')
                    @php $h = \Carbon\Carbon::today()->diffInDays($p->tgl_kembali_rencana); @endphp
                    <div class="denda-row">⚠ Denda: Rp {{ number_format($h*1000,0,',','.') }}</div>
                    @endif
                </td>
                <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tgl_kembali_rencana->format('d/m/Y') }}</td>
                <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="4">Belum ada peminjaman</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
