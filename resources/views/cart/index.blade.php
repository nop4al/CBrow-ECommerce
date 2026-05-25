@extends('layouts.app')
@section('title', 'Keranjang — ChipsBrow')

@section('content')
<section class="cart-section">
  <div class="container">
    <div class="section-header animate-in">
      <h1 class="section-title">Keranjang Belanja</h1>
    </div>
    
    <div id="cartContent">
      @if(empty($cartItems))
        <div class="cart-empty animate-in visible">
          <div class="cart-empty-icon">Cart</div>
          <p class="cart-empty-msg">Keranjang kamu masih kosong</p>
          <a href="{{ route('store') }}" class="btn-primary">Belanja Sekarang &rarr;</a>
        </div>
      @else
        <div class="cart-layout">
          <!-- Cart Items List -->
          <div class="cart-items">
            @foreach($cartItems as $item)
            <div class="cart-item animate-in visible">
              <img src="{{ asset($item['product']->image) }}" alt="{{ $item['product']->name }}" class="cart-item-img">
              <div class="cart-item-info">
                <h3 class="cart-item-name">{{ $item['product']->display_name }}</h3>
                <span class="cart-item-weight">{{ $item['product']->weight }}</span>
                <span class="cart-item-price">{{ $item['product']->formatted_price }}</span>
              </div>
              <div class="cart-item-actions">
                <form action="{{ route('cart.update') }}" method="POST" class="quantity-control" style="margin-bottom:0;">
                  @csrf
                  @method('PATCH')
                  <input type="hidden" name="slug" value="{{ $item['product']->slug }}">
                  <button type="submit" name="action" value="decrease" class="qty-btn qty-minus">−</button>
                  <input type="number" class="qty-input" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}" readonly>
                  <button type="submit" name="action" value="increase" class="qty-btn qty-plus">+</button>
                </form>
                <form action="{{ route('cart.remove', $item['product']->slug) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="cart-item-remove" aria-label="Hapus item">&times;</button>
                </form>
              </div>
            </div>
            @endforeach
          </div>

          <!-- Cart Summary Sidebar -->
          <div class="cart-summary">
            <div class="cart-summary-card">
              <h3 class="cart-summary-title">Ringkasan Pesanan</h3>
              
              @foreach($cartItems as $item)
              <div class="cart-summary-row" style="margin-bottom:8px;font-size:0.85rem;color:var(--text-muted);">
                <span>{{ $item['product']->name }} {{ $item['product']->variant ? '- '.$item['product']->variant : '' }} (x{{ $item['quantity'] }})</span>
                <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
              </div>
              @endforeach

              <div class="cart-summary-row" style="margin-top:16px;">
                <span>Subtotal</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
              </div>
              <div class="cart-summary-row">
                <span>Ongkir</span>
                <span class="cart-ongkir-free">Gratis</span>
              </div>
              <div class="cart-summary-divider"></div>
              <div class="cart-summary-row cart-summary-total">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
              </div>
              <a href="{{ route('checkout') }}" class="btn-primary cart-checkout-btn">Checkout &rarr;</a>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
