@extends('layouts.app')

@push('styles')
<style>
    .page-header { margin-bottom: 20px; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1e293b; }
    .page-header p  { font-size: 13px; color: #64748b; margin-top: 2px; }

    .table-card { background: #fff; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); overflow: hidden; }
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
    .badge-dipinjam  { background: #dbeafe; color: #1d4ed8; }
    .badge-terlambat { background: #fee2e2; color: #dc2626; }

    .denda-chip {
        display: inline-flex; align-items: center; gap: 4px;
        background: #fee2e2; color: #dc2626; border-radius: 6px;
        padding: 3px 9px; font-size: 12px; font-weight: 700;
    }
    .denda-chip.zero { background: #d1fae5; color: #065f46; }

    .btn-kembalikan {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 14px; border: none; border-radius: 7px;
        font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.15s;
    }
    .btn-kembalikan.normal { background: #f1f5f9; color: #374151; border: 1px solid #e2e8f0; }
    .btn-kembalikan.normal:hover { background: #e2e8f0; }
    .btn-kembalikan.danger { background: #dc2626; color: #fff; }
    .btn-kembalikan.danger:hover { background: #b91c1c; }
    .btn-kembalikan svg { width: 13px; height: 13px; }

    .sisa-hari { font-size: 11px; margin-top: 3px; }
    .sisa-hari.ok   { color: #10b981; }
    .sisa-hari.warn { color: #f59e0b; }
    .sisa-hari.late { color: #dc2626; font-weight: 700; }

    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-icon { color: #10b981; margin-bottom: 12px; }
    .empty-icon svg { width: 52px; height: 52px; }
    .empty-title { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
    .empty-sub   { font-size: 13px; color: #64748b; }

    /* Summary bar */
    .summary-bar {
        display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap;
    }
    .summary-chip {
        display: flex; align-items: center; gap: 8px;
        background: #fff; border-radius: 8px; padding: 10px 16px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06); font-size: 13px;
    }
    .summary-chip .val { font-weight: 700; font-size: 16px; }
    .summary-chip.red .val { color: #dc2626; }
    .summary-chip.blue .val { color: #2563eb; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Pengembalian Buku</h1>
    <p>Kembalikan buku yang sedang dipinjam</p>
</div>

@if($peminjaman->isNotEmpty())
<div class="summary-bar">
    <div class="summary-chip blue">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        <div><div style="font-size:11px;color:#64748b">Sedang Dipinjam</div><div class="val">{{ $peminjaman->count() }} buku</div></div>
    </div>
    @if($totalDenda > 0)
    <div class="summary-chip red">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div><div style="font-size:11px;color:#64748b">Total Denda Saat Ini</div><div class="val">Rp {{ number_format($totalDenda,0,',','.') }}</div></div>
    </div>
    @endif
</div>
@endif

<div class="table-card">
    @if($peminjaman->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="empty-title">Tidak ada buku yang perlu dikembalikan</div>
        <div class="empty-sub">Semua buku sudah dikembalikan</div>
    </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $p)
            @php
                $today    = \Carbon\Carbon::today();
                $selisih  = $today->diffInDays($p->tgl_kembali_rencana, false);
                $denda    = $selisih < 0 ? abs($selisih) * 1000 : 0;
                $terlambat = $p->status === 'terlambat';
                $sisaHari  = (int) $selisih;
            @endphp
            <tr class="{{ $terlambat ? 'row-terlambat' : '' }}">
                <td>
                    <strong>{{ $p->buku->judul_buku }}</strong><br>
                    <span style="font-size:11px;color:#94a3b8">{{ $p->buku->pengarang }}</span>
                    @if($terlambat)
                    <div class="sisa-hari late">⚠ {{ abs($sisaHari) }} hari terlambat</div>
                    @elseif($sisaHari <= 2)
                    <div class="sisa-hari warn">⏰ Sisa {{ $sisaHari }} hari lagi</div>
                    @else
                    <div class="sisa-hari ok">✓ Sisa {{ $sisaHari }} hari</div>
                    @endif
                </td>
                <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td>
                <td style="{{ $terlambat ? 'color:#dc2626;font-weight:700' : '' }}">
                    {{ $p->tgl_kembali_rencana->format('d/m/Y') }}
                </td>
                <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                <td>
                    @if($denda > 0)
                    <span class="denda-chip">Rp {{ number_format($denda,0,',','.') }}</span>
                    @else
                    <span class="denda-chip zero">Tidak ada</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('siswa.pengembalian.kembalikan', $p) }}"
                          onsubmit="return confirm('{{ $denda > 0 ? 'Buku terlambat! Denda Rp '.number_format($denda,0,',','.').' akan dikenakan. Lanjutkan?' : 'Kembalikan buku ini?' }}')">
                        @csrf
                        <button type="submit" class="btn-kembalikan {{ $terlambat ? 'danger' : 'normal' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                            {{ $terlambat ? 'Kembalikan + Bayar Denda' : 'Kembalikan' }}
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
