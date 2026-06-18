@extends('auth.authlayout.master')
@section('content')

<form method="POST" action="{{ url('/login') }}" autocomplete="off">
  @csrf
  <div class="form-group">
    <label for="username">Username</label>
    <input id="username" type="text" class="form-control" name="username"
           placeholder="Masukkan username" required autofocus>
  </div>

  <div class="form-group">
    <label for="password">Password</label>
    <input id="password" type="password" class="form-control" name="password"
           placeholder="Masukkan password" required>
  </div>

  <div class="form-group mt-4">
    <button type="submit" class="btn btn-primary btn-login">
      <i class="fas fa-sign-in-alt mr-2"></i> Masuk
    </button>
  </div>
</form>

@endsection
