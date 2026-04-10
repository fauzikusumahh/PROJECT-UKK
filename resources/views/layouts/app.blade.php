<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 175px; min-height: 100vh; background: #1e3a8a;
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; z-index: 100;
        }
        .sidebar-brand {
            padding: 16px 14px; font-size: 12px; font-weight: 600;
            color: #93c5fd; border-bottom: 1px solid #1e40af; letter-spacing: 0.5px;
        }
        .sidebar-nav { flex: 1; padding: 8px 0; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; color: #bfdbfe; text-decoration: none;
            font-size: 13px; transition: background 0.15s;
        }
        .sidebar-nav a:hover,
        .sidebar-nav a.active { background: #2563eb; color: #fff; }
        .sidebar-nav a svg { width: 16px; height: 16px; flex-shrink: 0; }
        .nav-badge {
            margin-left: auto; background: #ef4444; color: #fff;
            font-size: 10px; font-weight: 700; padding: 1px 6px;
            border-radius: 20px; min-width: 18px; text-align: center;
        }
        .sidebar-footer { padding: 14px; border-top: 1px solid #1e40af; }
        .sidebar-user { margin-bottom: 10px; }
        .sidebar-user .name { font-size: 13px; font-weight: 600; color: #fff; }
        .sidebar-user .role { font-size: 11px; color: #93c5fd; }
        .sidebar-footer form button {
            display: flex; align-items: center; gap: 8px;
            background: none; border: none; color: #bfdbfe;
            font-size: 13px; cursor: pointer; padding: 6px 0;
        }
        .sidebar-footer form button:hover { color: #fff; }

        /* ── Main ── */
        .main { margin-left: 175px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        /* ── Topbar ── */
        .topbar {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 12px 24px; display: flex; align-items: center; gap: 10px;
            font-size: 13px; color: #6b7280; position: sticky; top: 0; z-index: 50;
        }
        .topbar > svg { width: 16px; height: 16px; }
        .topbar > span { font-weight: 500; color: #374151; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }

        /* ── Notif bell ── */
        .notif-btn {
            position: relative; background: none; border: none; cursor: pointer;
            padding: 6px; border-radius: 8px; color: #64748b; transition: background 0.15s;
        }
        .notif-btn:hover { background: #f1f5f9; color: #1e293b; }
        .notif-btn svg { width: 20px; height: 20px; display: block; }
        .notif-badge {
            position: absolute; top: 2px; right: 2px; min-width: 16px; height: 16px;
            background: #ef4444; color: #fff; border-radius: 20px;
            font-size: 10px; font-weight: 700; display: flex; align-items: center;
            justify-content: center; padding: 0 4px; border: 2px solid #fff;
        }

        /* ── Notif dropdown ── */
        .notif-wrap { position: relative; }
        .notif-dropdown {
            display: none; position: absolute; top: calc(100% + 8px); right: 0;
            width: 340px; background: #fff; border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.14); border: 1px solid #e5e7eb;
            z-index: 300; overflow: hidden;
        }
        .notif-dropdown.open { display: block; }
        .notif-header {
            padding: 14px 16px 10px; border-bottom: 1px solid #f1f5f9;
            display: flex; align-items: center; justify-content: space-between;
        }
        .notif-header-title { font-size: 14px; font-weight: 700; color: #1e293b; }
        .notif-header-sub   { font-size: 11px; color: #94a3b8; }
        .notif-list { max-height: 320px; overflow-y: auto; }
        .notif-item {
            padding: 12px 16px; border-bottom: 1px solid #f8fafc;
            display: flex; gap: 12px; align-items: flex-start; transition: background 0.1s;
        }
        .notif-item:hover { background: #fafafa; }
        .notif-item:last-child { border-bottom: none; }
        .notif-icon {
            width: 36px; height: 36px; border-radius: 10px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .notif-icon svg { width: 18px; height: 18px; }
        .notif-icon.danger  { background: #fee2e2; color: #dc2626; }
        .notif-icon.warning { background: #fef3c7; color: #d97706; }
        .notif-text { flex: 1; min-width: 0; }
        .notif-text strong { font-size: 12px; font-weight: 700; color: #1e293b; display: block; margin-bottom: 2px; }
        .notif-text span   { font-size: 11px; color: #64748b; line-height: 1.4; display: block; }
        .notif-time        { font-size: 10px; color: #94a3b8; margin-top: 4px; }
        .notif-empty  { padding: 28px 16px; text-align: center; color: #94a3b8; font-size: 13px; }
        .notif-footer { padding: 10px 16px; border-top: 1px solid #f1f5f9; text-align: center; }
        .notif-footer a { font-size: 12px; color: #2563eb; text-decoration: none; font-weight: 600; }

        /* ── Content ── */
        .content { padding: 28px; flex: 1; }

        /* ── Alerts ── */
        .alert {
            padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;
            font-size: 13px; display: flex; align-items: flex-start; gap: 10px;
        }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        /* ── Denda banner (siswa) ── */
        .denda-banner {
            background: linear-gradient(135deg, #fef2f2, #fff5f5);
            border: 1.5px solid #fca5a5; border-radius: 10px;
            padding: 14px 18px; margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 14px;
        }
        .denda-banner-icon {
            width: 40px; height: 40px; background: #fee2e2; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .denda-banner-icon svg { width: 22px; height: 22px; color: #dc2626; }
        .denda-banner-body  { flex: 1; }
        .denda-banner-title { font-size: 14px; font-weight: 700; color: #991b1b; margin-bottom: 4px; }
        .denda-banner-list  { list-style: none; padding: 0; margin: 0; }
        .denda-banner-list li {
            font-size: 12px; color: #7f1d1d; padding: 3px 0;
            display: flex; align-items: center; gap: 6px;
        }
        .denda-banner-list li::before { content: '•'; color: #ef4444; font-size: 16px; line-height: 1; }
        .denda-banner-action {
            margin-top: 10px; display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px; background: #dc2626; color: #fff;
            border-radius: 6px; font-size: 12px; font-weight: 600;
            text-decoration: none; transition: background 0.15s;
        }
        .denda-banner-action:hover { background: #b91c1c; }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">Perpustakaan</div>
    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}"  class="{{ request()->routeIs('admin.dashboard')  ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.buku.index') }}"    class="{{ request()->routeIs('admin.buku*')    ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Kelola Buku
            </a>
            <a href="{{ route('admin.anggota.index') }}" class="{{ request()->routeIs('admin.anggota*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Kelola Anggota
            </a>
            <a href="{{ route('admin.transaksi.index') }}" class="{{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                Transaksi
            </a>
            <a href="{{ route('admin.denda.index') }}" class="{{ request()->routeIs('admin.denda*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Denda
                @php $jmlDenda = \App\Models\Peminjaman::where('status','terlambat')->count(); @endphp
                @if($jmlDenda > 0)
                    <span class="nav-badge">{{ $jmlDenda }}</span>
                @endif
            </a>
        @else
            <a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('siswa.peminjaman.index') }}" class="{{ request()->routeIs('siswa.peminjaman*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Peminjaman
            </a>
            <a href="{{ route('siswa.pengembalian.index') }}" class="{{ request()->routeIs('siswa.pengembalian*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                Pengembalian
                @php
                    $jmlTerlambat = auth()->user()->anggota
                        ? \App\Models\Peminjaman::where('anggota_id', auth()->user()->anggota->id)->where('status','terlambat')->count()
                        : 0;
                @endphp
                @if($jmlTerlambat > 0)
                    <span class="nav-badge">{{ $jmlTerlambat }}</span>
                @endif
            </a>
        @endif
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="name">{{ auth()->user()->name }}</div>
            <div class="role">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
        <span>Perpustakaan Digital</span>

        <div class="topbar-right">
            @php
                $notifItems = [];
                if (auth()->check() && auth()->user()->isSiswa()) {
                    $ang = auth()->user()->anggota;
                    if ($ang) {
                        $tlList = \App\Models\Peminjaman::with('buku')
                            ->where('anggota_id', $ang->id)
                            ->where('status', 'terlambat')->get();
                        foreach ($tlList as $tl) {
                            $h = \Carbon\Carbon::today()->diffInDays($tl->tgl_kembali_rencana);
                            $notifItems[] = ['type'=>'danger','title'=>'Buku Terlambat!',
                                'msg' => $tl->buku->judul_buku.' — '.$h.' hari. Denda: Rp '.number_format($h*1000,0,',','.'),
                                'time'=> 'Batas: '.$tl->tgl_kembali_rencana->format('d/m/Y')];
                        }
                        $sgList = \App\Models\Peminjaman::with('buku')
                            ->where('anggota_id', $ang->id)->where('status','dipinjam')
                            ->whereBetween('tgl_kembali_rencana',[\Carbon\Carbon::today(),\Carbon\Carbon::today()->addDays(2)])->get();
                        foreach ($sgList as $sg) {
                            $s = \Carbon\Carbon::today()->diffInDays($sg->tgl_kembali_rencana);
                            $notifItems[] = ['type'=>'warning','title'=>'Segera Kembalikan',
                                'msg' => $sg->buku->judul_buku.' — sisa '.$s.' hari.',
                                'time'=> 'Batas: '.$sg->tgl_kembali_rencana->format('d/m/Y')];
                        }
                    }
                }
            @endphp

            <div class="notif-wrap">
                <button class="notif-btn" id="notifBtn" onclick="toggleNotif(event)">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @if(count($notifItems) > 0)
                        <span class="notif-badge">{{ count($notifItems) }}</span>
                    @endif
                </button>
                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-header">
                        <span class="notif-header-title">Notifikasi</span>
                        <span class="notif-header-sub">{{ count($notifItems) }} pesan</span>
                    </div>
                    <div class="notif-list">
                        @forelse($notifItems as $n)
                        <div class="notif-item">
                            <div class="notif-icon {{ $n['type'] }}">
                                @if($n['type']==='danger')
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                @else
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </div>
                            <div class="notif-text">
                                <strong>{{ $n['title'] }}</strong>
                                <span>{{ $n['msg'] }}</span>
                                <span class="notif-time">{{ $n['time'] }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="notif-empty">Tidak ada notifikasi</div>
                        @endforelse
                    </div>
                    @if(auth()->user()->isSiswa())
                    <div class="notif-footer">
                        <a href="{{ route('siswa.pengembalian.index') }}">Lihat semua peminjaman →</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
        <div class="alert alert-success">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-error">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
        @endif
        @yield('content')
    </div>
</div>

<script>
function toggleNotif(e) {
    e.stopPropagation();
    document.getElementById('notifDropdown').classList.toggle('open');
}
document.addEventListener('click', function(e) {
    const dd = document.getElementById('notifDropdown');
    if (dd && !dd.contains(e.target)) dd.classList.remove('open');
});
</script>
@stack('scripts')
</body>
</html>
