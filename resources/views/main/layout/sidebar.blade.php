<!-- sidebar.blade.php -->
<div class="main-sidebar sidebar-style-1">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <a href="/dashboard">
        <img src="{{ asset('assets/kkomi.png') }}" alt="AWH" style="max-width: 140px; height: auto;">
      </a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="/dashboard">
        <img src="{{ asset('assets/kkomi.png') }}" alt="AWH" style="max-width: 30px; height: auto;">
      </a>
    </div>

    <ul class="sidebar-menu">
      @php $akses = session('user.akses', []); @endphp

      <li class="menu-header">Dashboard</li>
      <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="/dashboard"><i class="fas fa-home"></i> <span>Dashboard</span></a>
      </li>

      @if(in_array('master', $akses) || in_array('coa', $akses) || in_array('akun', $akses))
      <li class="menu-header">Master Data</li>
      @endif

      @if(in_array('akun', $akses))
      <li class="{{ Request::is('user*') ? 'active' : '' }}">
        <a class="nav-link" href="/user"><i class="fas fa-users"></i> <span>Akun</span></a>
      </li>
      @endif

      @if(in_array('coa', $akses))
      <li class="{{ Request::is('coa*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('coa.index') }}"><i class="fas fa-book"></i> <span>COA</span></a>
      </li>
      @endif

      @if(in_array('master', $akses))
      <li class="{{ Request::is('kat-bahan-baku*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('kat-bahan-baku.index') }}"><i class="fas fa-tags"></i> <span>Kategori Bahan Baku</span></a>
      </li>
      <li class="{{ Request::is('bahan-baku*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('bahan-baku.index') }}"><i class="fas fa-boxes"></i> <span>Bahan Baku</span></a>
      </li>
      <li class="{{ Request::is('menu*') && !Request::is('event*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('menu.index') }}"><i class="fas fa-utensils"></i> <span>Menu</span></a>
      </li>
      <li class="{{ Request::is('pemasok*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('pemasok.index') }}"><i class="fas fa-truck"></i> <span>Pemasok</span></a>
      </li>
      <li class="{{ Request::is('mitra*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('mitra.index') }}"><i class="fas fa-handshake"></i> <span>Mitra</span></a>
      </li>
      @endif

      @if(in_array('transaksi', $akses))
      <li class="menu-header">Transaksi</li>
      <li class="{{ Request::is('stok-masuk*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('stok-masuk.index') }}"><i class="fas fa-arrow-down"></i> <span>Pembelian</span></a>
      </li>
      <li class="{{ Request::is('stok-keluar*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('stok-keluar.index') }}"><i class="fas fa-arrow-up"></i> <span>Pemakaian Bahan Baku</span></a>
      </li>
      <li class="{{ Request::is('event*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('event.index') }}"><i class="fas fa-calendar-alt"></i> <span>Event</span></a>
      </li>
      @endif

      @if(in_array('laporan', $akses))
      <li class="menu-header">Laporan</li>
      <li class="{{ Request::is('jurnal*') ? 'active' : '' }}">
        <a class="nav-link" href="/jurnal"><i class="fas fa-file-alt"></i> <span>Jurnal Umum</span></a>
      </li>
      <li class="{{ Request::is('kartu-stok*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('laporan.kartu-stok') }}"><i class="fas fa-clipboard-list"></i> <span>Daftar Stok Bahan Baku</span></a>
      </li>
      @endif

      <li class="menu-header">Lainnya</li>
      <li>
        <a class="nav-link" href="{{ route('logout') }}" style="color:#FF4757 !important;"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
      </li>
    </ul>
  </aside>
</div>