<!DOCTYPE html>
<html lang="en">

<head>
  @include('main.layout.head') <!-- Memasukkan file head -->
</head>

<body>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      
      <nav class="navbar navbar-expand-lg main-navbar">
        <form class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
          </ul>
        </form>
        <ul class="navbar-nav navbar-right">
          <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
              <div class="d-sm-none d-lg-inline-block">Hi, {{ session('user.nama_user')  }}</div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="dropdown-title">Last Login at {{ session('user.last_update') }}</div>
              <div class="dropdown-divider"></div>
              <a href="{{ url('/logout')}}" class="dropdown-item has-icon text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>
      
      @include('main.layout.sidebar')
      
      <div class="main-content">
        @yield('content') <!-- Tempat untuk konten dari halaman lain -->
      </div>
      
      @include('main.layout.footer')
    </div>
  </div>
</body>

</html>
