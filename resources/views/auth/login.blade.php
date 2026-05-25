@extends('layouts.app')
@section('title', 'Login & Register — ChipsBrow')
@section('content')
<section class="auth-section">
  <div class="container">
    <div class="auth-container">
      <div class="auth-card">

        <div class="auth-header">
          <a href="{{ route('home') }}" class="nav-logo">Chips<span>Brow</span></a>
          <p class="auth-subtitle">Masuk atau daftar untuk melanjutkan</p>
        </div>

        <div class="auth-tabs">
          <button class="auth-tab active" id="tabLogin" type="button">Masuk</button>
          <button class="auth-tab" id="tabRegister" type="button">Daftar</button>
        </div>

        {{-- Login Form --}}
        <form class="auth-form" id="loginForm" action="{{ url('/login') }}" method="POST">
          @csrf
          @if($errors->has('email') && !old('_register'))
          <div class="auth-error show">{{ $errors->first('email') }}</div>
          @endif

          <div class="form-field">
            <label for="loginEmail">Email</label>
            <input type="email" id="loginEmail" name="email" placeholder="nama@email.com" required value="{{ old('_register') ? '' : old('email') }}">
          </div>

          <div class="form-field">
            <label for="loginPassword">Password</label>
            <input type="password" id="loginPassword" name="password" placeholder="Masukkan password" required>
          </div>

          <button type="submit" class="btn-primary auth-submit">Masuk</button>
        </form>

        {{-- Register Form --}}
        <form class="auth-form" id="registerForm" action="{{ route('register') }}" method="POST" style="display:none;">
          @csrf
          <input type="hidden" name="_register" value="1">

          @if($errors->any() && old('_register'))
          <div class="auth-error show">
            @foreach($errors->all() as $e){{ $e }}<br>@endforeach
          </div>
          @endif

          @if(session('register_success'))
          <div class="auth-success show">{{ session('register_success') }}</div>
          @endif

          <div class="form-field">
            <label for="registerName">Nama Lengkap</label>
            <input type="text" id="registerName" name="name" placeholder="Nama lengkap kamu" required value="{{ old('name') }}">
          </div>

          <div class="form-field">
            <label for="registerEmail">Email</label>
            <input type="email" id="registerEmail" name="email" placeholder="nama@email.com" required value="{{ old('_register') ? old('email') : '' }}">
          </div>

          <div class="form-field">
            <label for="registerPhone">No. Telepon</label>
            <input type="tel" id="registerPhone" name="phone" placeholder="08xxxxxxxxxx" required value="{{ old('phone') }}">
          </div>

          <div class="form-field">
            <label for="registerPassword">Password</label>
            <input type="password" id="registerPassword" name="password" placeholder="Buat password" required minlength="6">
          </div>

          <div class="form-field">
            <label for="registerConfirm">Konfirmasi Password</label>
            <input type="password" id="registerConfirm" name="password_confirmation" placeholder="Ulangi password" required>
          </div>

          <button type="submit" class="btn-primary auth-submit">Daftar</button>
        </form>

        <div class="auth-divider">atau</div>

        <a href="{{ route('store') }}" class="auth-guest-link">Lanjut tanpa akun &rarr;</a>

      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function() {
  var tabLogin = document.getElementById('tabLogin');
  var tabRegister = document.getElementById('tabRegister');
  var loginForm = document.getElementById('loginForm');
  var registerForm = document.getElementById('registerForm');

  tabLogin.addEventListener('click', function() {
    tabLogin.classList.add('active');
    tabRegister.classList.remove('active');
    loginForm.style.display = '';
    registerForm.style.display = 'none';
  });

  tabRegister.addEventListener('click', function() {
    tabRegister.classList.add('active');
    tabLogin.classList.remove('active');
    registerForm.style.display = '';
    loginForm.style.display = 'none';
  });

  @if(old('_register'))
  tabRegister.click();
  @endif
})();
</script>
@endpush
