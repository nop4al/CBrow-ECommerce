<nav class="navbar" id="navbar">
  <div class="container">
    <a href="{{ route('home') }}" class="nav-logo">Chips<span>Brow</span></a>
    <div class="nav-links" id="navLinks">
      <a href="{{ route('store') }}">Store</a>
      @hasSection('is_home')
        <a href="#features">Keunggulan</a>
        <a href="#testimonials">Testimoni</a>
      @else
        <a href="{{ route('cart') }}" class="nav-cart-link">
          Keranjang
          @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
          <span class="cart-badge" style="{{ $cartCount > 0 ? '' : 'display:none' }}">{{ $cartCount }}</span>
        </a>
        @auth
          <a href="{{ route('order.history') }}" id="accountLink">{{ explode(' ', auth()->user()->name)[0] }}</a>
        @else
          <a href="{{ route('login') }}" id="accountLink">Login</a>
        @endauth
      @endif
    </div>
    <button class="nav-menu-btn" id="navMenuBtn" aria-label="Toggle menu">&#9776;</button>
  </div>
</nav>
