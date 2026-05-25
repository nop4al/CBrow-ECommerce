@extends('layouts.app')
@section('title', 'Status Pesanan — ChipsBrow')

@section('content')
<section class="status-section">
  <div class="container">
    <div class="section-header">
      <p class="section-label">Tracking</p>
      <h1 class="section-title">Status Pesanan</h1>
      <p class="section-subtitle">Masukkan nomor pesanan untuk melacak status pengiriman kamu.</p>
    </div>

    <!-- Lookup Bar -->
    <form action="{{ route('order.lookup') }}" method="POST" class="status-lookup">
      @csrf
      <input type="text" name="order_number" id="orderIdInput" placeholder="Masukkan No. Pesanan (contoh: CB-260520-1234)" value="{{ $orderNumber ?? '' }}" required>
      <button type="submit" class="status-lookup-btn" id="searchBtn">Cari Pesanan</button>
    </form>

    @if($orderNumber && !$order)
    <!-- Not Found State -->
    <div class="status-not-found show" id="notFoundState">
      <div class="status-not-found-icon">&times;</div>
      <p>Pesanan "{{ $orderNumber }}" tidak ditemukan. Pastikan nomor pesanan sudah benar.</p>
    </div>
    @endif

    @if($order)
    @php
      $stepMap = ['pending'=>1, 'paid'=>2, 'processing'=>2, 'shipped'=>3, 'completed'=>4];
      $activeStep = $stepMap[$order->status] ?? 1;
      
      $isCompleted = ($order->status === 'completed');
    @endphp
    <!-- Result Area -->
    <div class="status-result show" id="statusResult">

      <!-- Stepper -->
      <div class="status-stepper" id="statusStepper">
        <div class="status-step {{ $activeStep >= 1 ? 'completed' : '' }} {{ $activeStep == 1 && !$isCompleted ? 'active' : '' }}">
          <div class="status-step-dot">1</div>
          <div class="status-step-label">Menunggu Pembayaran</div>
        </div>
        <div class="status-step {{ $activeStep >= 2 ? 'completed' : '' }} {{ $activeStep == 2 && !$isCompleted ? 'active' : '' }}">
          <div class="status-step-dot">2</div>
          <div class="status-step-label">Diproses</div>
        </div>
        <div class="status-step {{ $activeStep >= 3 ? 'completed' : '' }} {{ $activeStep == 3 && !$isCompleted ? 'active' : '' }}">
          <div class="status-step-dot">3</div>
          <div class="status-step-label">Dikirim</div>
        </div>
        <div class="status-step {{ $isCompleted ? 'completed active' : '' }}">
          <div class="status-step-dot">&check;</div>
          <div class="status-step-label">Selesai</div>
        </div>
      </div>

      <!-- Details Card -->
      <div class="status-details" id="statusDetails">
        <h2 class="status-details-title">Detail Pesanan</h2>
        
        <div class="status-details-grid" id="detailsGrid">
          <div class="status-details-row">
            <div class="status-details-label">No. Pesanan</div>
            <div class="status-details-value highlight">{{ $order->order_number }}</div>
          </div>
          <div class="status-details-row">
            <div class="status-details-label">Tanggal</div>
            <div class="status-details-value">{{ $order->created_at->format('d M Y, H:i') }}</div>
          </div>
          <div class="status-details-row">
            <div class="status-details-label">Status</div>
            <div class="status-details-value">
               @if(in_array($order->status, ['pending', 'expired']))
                <span class="history-order-status status-pending">{{ $order->status_label }}</span>
              @elseif($order->status == 'paid' || $order->status == 'completed')
                <span class="history-order-status status-completed">{{ $order->status_label }}</span>
              @elseif($order->status == 'processing')
                <span class="history-order-status status-processing">{{ $order->status_label }}</span>
              @elseif($order->status == 'shipped')
                <span class="history-order-status status-shipped">{{ $order->status_label }}</span>
              @else
                <span class="history-order-status status-pending">{{ $order->status_label }}</span>
              @endif
            </div>
          </div>
          <div class="status-details-row">
            <div class="status-details-label">Nama</div>
            <div class="status-details-value">{{ $order->customer_name }}</div>
          </div>
          <div class="status-details-row">
            <div class="status-details-label">No. Telepon</div>
            <div class="status-details-value">{{ $order->customer_phone }}</div>
          </div>
          <div class="status-details-row">
            <div class="status-details-label">Email</div>
            <div class="status-details-value">{{ $order->customer_email }}</div>
          </div>
          <div class="status-details-row full-width">
            <div class="status-details-label">Alamat</div>
            <div class="status-details-value">{{ $order->shipping_address }}</div>
          </div>
          <div class="status-details-row">
            <div class="status-details-label">Pembayaran</div>
            <div class="status-details-value">Midtrans</div>
          </div>
        </div>
        
        <div class="status-items" id="statusItems">
          <div class="status-items-title">Item Pesanan</div>
          @foreach($order->items as $item)
          <div class="status-item">
            <span>{{ $item->product_name }} {{ $item->product_variant ? '('.$item->product_variant.')' : '' }} x{{ $item->quantity }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
          </div>
          @endforeach
          <div class="status-total">
            <span>Total</span>
            <span>{{ $order->formatted_total }}</span>
          </div>
        </div>
        
      </div>

    </div>
    @endif
  </div>
</section>

@if(request('payment_success'))
<div class="toast show" style="background:var(--success);color:#fff;z-index:9999;">
  Pembayaran Berhasil! Pesanan sedang diproses.
</div>
@endif

@endsection
