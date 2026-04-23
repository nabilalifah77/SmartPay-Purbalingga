{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') — Purbalingga</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/purbalingga.css') }}">
@stack('styles')
</head>
<body>
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>
<div class="app">

  {{-- SIDEBAR --}}
  <aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-logo">
      <div class="logo-mark">𐒡</div>
      <span class="logo-text">Purbalingga</span>
    </a>

    <span class="nav-section">Utama</span>
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <span class="nav-icon">🏠</span> Dashboard
    </a>

    <span class="nav-section">Kartu & Transaksi</span>
    <a href="{{ route('payment.index') }}" class="nav-item {{ request()->routeIs('payment.*') ? 'active' : '' }}">
      <span class="nav-icon">💳</span> Payment Card
    </a>
    <a href="{{ route('history.index') }}" class="nav-item {{ request()->routeIs('history.*') ? 'active' : '' }}">
      <span class="nav-icon">📋</span> Riwayat Transaksi
    </a>

    <span class="nav-section">Pembayaran</span>
    <a href="{{ route('qr.index') }}" class="nav-item {{ request()->routeIs('qr.*') ? 'active' : '' }}">
      <span class="nav-icon">📱</span> QR Payment
    </a>
    <a href="{{ route('nfc.index') }}" class="nav-item {{ request()->routeIs('nfc.*') ? 'active' : '' }}">
      <span class="nav-icon">📶</span> NFC Reader
    </a>

    <span class="nav-section">Promo & Layanan</span>
    <a href="{{ route('voucher.index') }}" class="nav-item {{ request()->routeIs('voucher.*') ? 'active' : '' }}">
      <span class="nav-icon">🏷️</span> Voucher NFC <span class="nav-badge">3</span>
    </a>
    <a href="{{ route('promo.index') }}" class="nav-item {{ request()->routeIs('promo.*') ? 'active' : '' }}">
      <span class="nav-icon">🎁</span> Promosi
    </a>
    <a href="{{ route('blockchain.index') }}" class="nav-item {{ request()->routeIs('blockchain.*') ? 'active' : '' }}">
      <span class="nav-icon">⛓️</span> Blockchain
    </a>

    <div class="sidebar-footer">
      <a href="{{ route('profile.index') }}" class="user-chip" style="margin-bottom:8px;">
        <div class="avatar">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
        <div style="min-width:0;overflow:hidden;">
          <div class="u-name" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
            {{ Str::limit(Auth::user()->name ?? 'User', 16) }}
          </div>
          <div class="u-role">{{ ucfirst(Auth::user()->role ?? 'user') }}</div>
        </div>
      </a>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="nav-item" style="width:100%;background:none;border:1px solid transparent;cursor:pointer;font-family:inherit;">
          <span class="nav-icon">🚪</span> Keluar
        </button>
      </form>
    </div>
  </aside>

  {{-- MAIN --}}
  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <button class="hamburger" onclick="toggleSidebar()">☰</button>
        <div>
          <div class="topbar-title">@yield('page-title','Dashboard')</div>
          @hasSection('breadcrumb')
            <div style="font-size:11px;color:var(--tx3);">@yield('breadcrumb')</div>
          @endif
        </div>
      </div>
      <div class="topbar-right">
        <span style="font-size:12px;color:var(--tx3);" class="hide-mobile">{{ now()->isoFormat('D MMM Y') }}</span>
        <div class="icon-btn" title="Notifikasi"><span>🔔</span><span class="dot"></span></div>
        <div class="icon-btn" title="Pengaturan"><span>⚙️</span></div>
        @yield('topbar-actions')
      </div>
    </header>

    <main class="content">
      @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
      @if(session('error'))<div class="alert alert-error">❌ {{ session('error') }}</div>@endif
      @if(session('info'))<div class="alert alert-info">ℹ️ {{ session('info') }}</div>@endif
      @if($errors->any())<div class="alert alert-error">❌ {{ $errors->first() }}</div>@endif
      @yield('content')
    </main>
  </div>

</div>

{{-- BOTTOM NAV (mobile) --}}
<nav class="bottom-nav">
  <div class="bnav {{ request()->routeIs('dashboard') ? 'active' : '' }}" onclick="location='{{ route('dashboard') }}'">
    <span class="bico">🏠</span>Home
  </div>
  <div class="bnav {{ request()->routeIs('payment.*') ? 'active' : '' }}" onclick="location='{{ route('payment.index') }}'">
    <span class="bico">💳</span>Kartu
  </div>
  <div class="bnav {{ request()->routeIs('qr.*','nfc.*') ? 'active' : '' }}" onclick="location='{{ route('qr.index') }}'">
    <span class="bico">📱</span>Bayar
  </div>
  <div class="bnav {{ request()->routeIs('voucher.*') ? 'active' : '' }}" onclick="location='{{ route('voucher.index') }}'">
    <span class="bico">🏷️</span>Voucher
  </div>
  <div class="bnav {{ request()->routeIs('profile.*') ? 'active' : '' }}" onclick="location='{{ route('profile.index') }}'">
    <span class="bico">👤</span>Profil
  </div>
</nav>

<script>
function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('overlay').classList.toggle('show');
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('overlay').classList.remove('show');
}
document.addEventListener('keydown',e=>{ if(e.key==='Escape') closeSidebar(); });
</script>
@stack('scripts')
</body>
</html>
