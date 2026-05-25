@extends('layouts.app')
@section('title', 'Checkout — ChipsBrow')

@section('content')
<section class="order-section order-page">
  <div class="container">
    <div class="section-header">
      <p class="section-label">Order</p>
      <h1 class="section-title">Checkout</h1>
      <p class="section-subtitle">Lengkapi informasi di bawah untuk menyelesaikan pesanan kamu.</p>
    </div>

    <div class="order-layout" id="orderLayout">
      <!-- Left: Form -->
      <form action="{{ route('checkout.store') }}" method="POST" class="order-form" id="orderForm">
        @csrf
        
        <!-- Section 1: Detail Pesanan -->
        <div class="order-form-section">
          <h2 class="order-form-heading">Detail Pesanan</h2>
          <div id="checkoutItems">
            @foreach($cartItems as $item)
            <div class="checkout-item">
              <img class="checkout-item-img" src="{{ asset($item['product']->image) }}" alt="{{ $item['product']->name }}">
              <div class="checkout-item-info">
                <div class="checkout-item-name">{{ $item['product']->display_name }}</div>
                <div class="checkout-item-meta">{{ $item['product']->weight }} &middot; Qty: {{ $item['quantity'] }}</div>
              </div>
              <div class="checkout-item-price">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
            </div>
            @endforeach
          </div>
        </div>

        <!-- Section 2: Catatan -->
        <div class="order-form-section">
          <h2 class="order-form-heading">Catatan Pesanan</h2>
          <div class="form-field">
            <label for="notes">Catatan (opsional)</label>
            <textarea id="notes" name="notes" placeholder="Contoh: Tolong packing extra bubble wrap..." rows="3">{{ old('notes') }}</textarea>
          </div>
        </div>

        <!-- Section 3: Informasi Pemesan -->
        <div class="order-form-section">
          <h2 class="order-form-heading">Informasi Pemesan</h2>
          <div class="form-row">
            <div class="form-field">
              <label for="custName">Nama Lengkap *</label>
              <input type="text" id="custName" name="customer_name" value="{{ old('customer_name', Auth::check() ? Auth::user()->name : '') }}" placeholder="Nama lengkap kamu" required>
            </div>
            <div class="form-field">
              <label for="custPhone">No. Telepon *</label>
              <input type="tel" id="custPhone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" required>
            </div>
          </div>
          <div class="form-field">
            <label for="custEmail">Email *</label>
            <input type="email" id="custEmail" name="customer_email" value="{{ old('customer_email', Auth::check() ? Auth::user()->email : '') }}" placeholder="email@contoh.com" required>
          </div>
          <div class="form-field">
            <label for="custAddress">Alamat Pengiriman *</label>
            <textarea id="custAddress" name="shipping_address" placeholder="Alamat lengkap termasuk kota dan kode pos" rows="3" required>{{ old('shipping_address') }}</textarea>
          </div>
        </div>

        <!-- Section 4: Metode Pembayaran -->
        <div class="order-form-section">
          <h2 class="order-form-heading">Metode Pembayaran</h2>
          <div class="payment-options">
            <label class="payment-option">
              <input type="radio" name="payment_method" value="transfer" checked>
              <div class="payment-option-box">
                <span class="payment-option-title">Transfer Bank</span>
                <span class="payment-option-desc">BCA / Mandiri / BNI</span>
              </div>
            </label>
            <label class="payment-option">
              <input type="radio" name="payment_method" value="ewallet">
              <div class="payment-option-box">
                <span class="payment-option-title">E-Wallet</span>
                <span class="payment-option-desc">GoPay / OVO / DANA</span>
              </div>
            </label>
            <label class="payment-option">
              <input type="radio" name="payment_method" value="cod">
              <div class="payment-option-box">
                <span class="payment-option-title">COD</span>
                <span class="payment-option-desc">Bayar di Tempat</span>
              </div>
            </label>
          </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-primary order-submit-btn" id="submitBtn">Konfirmasi Pesanan &rarr;</button>
      </form>

      <!-- Right: Summary -->
      <aside class="order-summary">
        <div class="order-summary-card">
          <h3 class="order-summary-title">Ringkasan Pesanan</h3>
          <div class="order-summary-rows" id="summaryRows">
            @foreach($cartItems as $item)
            <div class="order-summary-row">
              <span>{{ $item['product']->display_name }} x{{ $item['quantity'] }}</span>
              <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
            </div>
            @endforeach
            
            <div class="order-summary-row" style="margin-top: 12px;">
              <span>Subtotal</span>
              <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="order-summary-row">
              <span>Ongkir</span>
              <span style="color:var(--accent);">Gratis</span>
            </div>
            <div class="order-summary-divider"></div>
            <div class="order-summary-row">
              <span class="order-summary-total">Total</span>
              <span class="order-summary-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
          </div>
          <div class="order-summary-note">
            <p>🚚 Gratis ongkir untuk semua pesanan saat ini.</p>
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>
@endsection
