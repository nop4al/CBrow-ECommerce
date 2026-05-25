@extends('layouts.app')
@section('title', 'Riwayat Pesanan — ChipsBrow')

@section('content')
<section class="history-section">
  <div class="container">
    <div class="section-header">
      <h1 class="section-title">Riwayat Pesanan</h1>
    </div>

    <!-- User Info Header -->
    <div class="history-user-info" id="userInfo">
      <div class="history-user-left">
        <div class="history-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <div class="history-user-details">
          <span class="history-user-name">{{ Auth::user()->name }}</span>
          <span class="history-user-email">{{ Auth::user()->email }}</span>
        </div>
      </div>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout" id="btnLogout">Logout</button>
      </form>
    </div>

    <!-- History List -->
    <div class="history-list" id="historyList">
      @if($orders->isEmpty())
        <div class="history-empty">
          <div class="history-empty-icon">—</div>
          <h2 class="history-empty-title">Belum ada pesanan</h2>
          <p class="history-empty-desc">Yuk mulai belanja!</p>
          <a href="{{ route('store') }}" class="btn-primary">Belanja Sekarang &rarr;</a>
        </div>
      @else
        @foreach($orders as $order)
        <a href="{{ route('order.status', $order->order_number) }}" class="history-card">
          <div class="history-card-header">
            <div class="history-card-header-left" style="display: flex; align-items: center; gap: 12px;">
              <span class="history-order-id">{{ $order->order_number }}</span>
              <span class="history-order-date">{{ $order->created_at->format('d M Y') }}</span>
            </div>
            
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
          
          <div class="history-card-items">
            @foreach($order->items as $item)
            <div class="history-card-item">
              <span class="history-item-name">{{ $item->product_name }} {{ $item->product_variant ? '— '.$item->product_variant : '' }} x{{ $item->quantity }}</span>
              <span class="history-item-price">{{ $item->formatted_price }}</span>
            </div>
            @endforeach
          </div>
          
          <div class="history-card-total">
            <span>Total</span>
            <span>{{ $order->formatted_total }}</span>
          </div>
        </a>
        @endforeach
      @endif
    </div>
  </div>
</section>
@endsection
