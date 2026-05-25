@extends('layouts.app')
@section('title', 'Store — ChipsBrow')
@section('content')
<section class="store-section">
  <div class="container">
    <div class="section-header" style="margin-bottom: 40px;">
      <h1 class="section-title">Store ChipsBrow</h1>
      <p class="section-subtitle">Pilih produk favorit kamu dan pesan sekarang</p>
    </div>
    <div class="store-grid" id="storeGrid">
      @foreach($grouped as $item)
      <div class="store-card animate-in" data-delay="{{ $loop->iteration }}">
        @if($item['out_of_stock'])
        <div class="store-card-overlay"><span>HABIS</span></div>
        @endif
        <a href="{{ route('store.show', $item['slug']) }}" class="store-card-link">
          <div class="store-card-img"><img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}"><span class="product-card-tag">{{ $item['badge'] }}</span></div>
          <div class="store-card-body">
            <h3 class="store-card-name">{{ $item['name'] }}</h3>
            <p class="store-card-desc">{{ Str::limit($item['description'], 80) }}</p>
            <div class="store-card-footer">
              <span class="store-card-price">Mulai Rp {{ number_format($item['min_price'], 0, ',', '.') }}</span>
              <span class="store-card-action">Lihat Detail &rarr;</span>
            </div>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
