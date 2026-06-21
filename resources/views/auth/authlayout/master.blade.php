<!-- Login Auth Layout Master - AWH Orange Theme -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Login &mdash; Pencatatan Stok KKOMI</title>
  <link rel="icon" href="{{ asset('assets/kkomi.png') }}" type="image/png">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('assets/css/all.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Template + Theme CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/awh-theme.css') }}">
</head>
<body>
  <div class="awh-login-wrapper">
    <div class="awh-login-card">
      <div class="logo-wrapper">
        <img src="{{ asset('assets/kkomi.png') }}" alt="AWH Logo">
      </div>
      <h4>Selamat Datang</h4>
      <p class="subtitle">Silakan login ke sistem Pencatatan Stok KKOMI</p>

      @yield('content')
    </div>
  </div>

  @include('auth.authlayout.footer')
</body>
</html>
