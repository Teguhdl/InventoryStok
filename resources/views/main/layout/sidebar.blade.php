<div class="main-sidebar">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ url('/dashboard')}}">Pencatatan Stok AWH</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="{{ url('/dashboard')}}">AWH</a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="nav-item dropdown">
                <a href="{{ url('/dashboard')}}" class="nav-link"><i class="fas fa-fire"></i><span>Dashboard</span></a>
            </li>
            @php
                 $akses = session('user.akses', []);
            @endphp

            @if(in_array('master', $akses))
            <li class="menu-header">Master Data</li>
            <li class="nav-item dropdown">
              @if(in_array('coa', $akses) || in_array('akun', $akses))
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-th"></i> <span>Akun</span></a>
                <ul class="dropdown-menu">
                    @if(in_array('coa', $akses))
                    <li><a class="nav-link" href="{{ url('/coa')}}">COA</a></li>
                    @endif
                     @if(in_array('akun', $akses))
                    <li><a class="nav-link" href="{{ url('/user')}}">User Akun</a></li>
                    @endif
                </ul>
             @endif
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-th"></i> <span>Bahan Baku & Menu</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ url('/kat-bahan-baku')}}">Kategori Bahan Baku</a></li>
                    <li><a class="nav-link" href="{{ url('/bahan-baku')}}">Bahan Baku</a></li>
                    <li><a class="nav-link" href="{{ url('/menu')}}">Menu</a></li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-th"></i> <span>Vendor</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ url('/pemasok')}}">Pemasok</a></li>
                    <!-- <li><a class="nav-link" href="{{ url('/mitra')}}">Mitra</a></li> -->
                </ul>
            </li>
            @endif

            @if(in_array('transaksi', $akses))
            <li class="menu-header">Transaksi</li>
            <li class="nav-item dropdown">
                <a href="{{ url('/stok-masuk')}}" class="nav-link"><i class="fa fa-shopping-basket"></i><span>Pembelian</span></a>
            </li>
            <li class="nav-item dropdown">
                <a href="{{ url('/stok-keluar')}}" class="nav-link"><i class="fa fa-shopping-cart"></i><span>Pemakaian Bahan Baku</span></a>
            </li>
            @endif

            @if(in_array('laporan', $akses))
            <li class="menu-header">Laporan</li>
            <li class="nav-item dropdown">
                <a href="{{ url('/jurnal')}}" class="nav-link"><i class="fa fa-fire"></i><span>Jurnal Umum</span></a>
            </li>
            <li class="nav-item dropdown">
                <a href="{{ url('/kartu-stok')}}" class="nav-link"><i class="fa fa-fire"></i><span>Daftar Stok bahan baku</span></a>
            </li>
            @endif

        </ul>
    </aside>
</div>