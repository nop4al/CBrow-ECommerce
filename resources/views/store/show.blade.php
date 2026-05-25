@extends('layouts.app')
@section('title', $product->display_name . ' — ChipsBrow')

@section('content')
<section class="pdp-section">
  <div class="container">
    <!-- Breadcrumb -->
    <nav class="pdp-breadcrumb animate-in">
      <a href="{{ route('home') }}">Home</a>
      <span class="pdp-breadcrumb-sep">›</span>
      <a href="{{ route('store') }}">Store</a>
      <span class="pdp-breadcrumb-sep">›</span>
      <span class="pdp-breadcrumb-current">{{ $product->display_name }}</span>
    </nav>

    <div class="pdp-layout">
      <!-- LEFT: Image Gallery -->
      <div class="pdp-gallery animate-in">
        <div class="pdp-gallery-main">
          <img src="{{ asset($product->image) }}" alt="{{ $product->display_name }}">
          <span class="pdp-gallery-badge">{{ str_contains($product->slug, 'cookies') ? 'New' : 'Best Seller' }}</span>
        </div>
      </div>

      <!-- CENTER: Product Info -->
      <div class="pdp-info animate-in" data-delay="1">
        <h1 class="pdp-info-name">{{ $product->display_name }}</h1>
        <div class="pdp-info-meta">
          <span class="pdp-info-sold">Terjual 100+</span>
          <span class="pdp-info-divider">•</span>
          <span class="pdp-info-rating">★ 4.9 <small>(83 rating)</small></span>
        </div>
        <div class="pdp-info-price">{{ $product->formatted_price }}</div>

        <!-- Variant Selector -->
        @if($variants->count() > 1)
        <div class="pdp-variants">
          <p class="pdp-variants-label">Pilih Varian:</p>
          <div class="pdp-variants-options">
            @foreach($variants as $v)
            <a href="{{ route('store.show', $v->slug) }}" class="pdp-variant-btn {{ $v->id == $product->id ? 'active' : '' }}">
              {{ $v->variant ? $v->variant . ' (' . $v->weight . ')' : $v->weight }}
            </a>
            @endforeach
          </div>
        </div>
        @endif

        <!-- Tabs -->
        <div class="pdp-tabs">
          <button class="pdp-tab active" id="tabDetail" type="button">Detail Produk</button>
          <button class="pdp-tab" id="tabInfo" type="button">Info Penting</button>
        </div>

        <!-- Tab Content: Detail -->
        <div class="pdp-tab-content" id="tabContentDetail">
          <div class="pdp-detail-list">
            <div class="pdp-detail-row">
              <span class="pdp-detail-label">Kondisi</span>
              <span class="pdp-detail-value">Baru</span>
            </div>
            <div class="pdp-detail-row">
              <span class="pdp-detail-label">Berat Satuan</span>
              <span class="pdp-detail-value">{{ $product->weight }}</span>
            </div>
            <div class="pdp-detail-row">
              <span class="pdp-detail-label">Min. Beli</span>
              <span class="pdp-detail-value">1 Buah</span>
            </div>
            <div class="pdp-detail-row">
              <span class="pdp-detail-label">Etalase</span>
              <span class="pdp-detail-value"><a href="{{ route('store') }}" class="pdp-detail-link">Semua Etalase</a></span>
            </div>
          </div>
          <div class="pdp-detail-desc">
            <p>{{ $product->description }}</p>
            <p style="margin-top:12px;color:var(--text-muted);font-size:0.85rem;">
              Produk {{ $product->name }} dibuat dengan bahan-bahan premium berkualitas tinggi.
              Setiap batch diproduksi fresh setiap hari tanpa bahan pengawet atau perasa buatan.
              Cocok untuk dinikmati sendiri maupun sebagai hadiah spesial untuk orang tersayang.
            </p>
          </div>
        </div>

        <!-- Tab Content: Info -->
        <div class="pdp-tab-content" id="tabContentInfo" style="display:none">
          <div class="pdp-info-important">
            <p>— <strong>Pengiriman:</strong> Pesanan dikirim H+1 setelah pembayaran dikonfirmasi.</p>
            <p>— <strong>Penyimpanan:</strong> Simpan di tempat sejuk dan kering. Best consumed dalam 7 hari.</p>
            <p>— <strong>Kemasan:</strong> Dikemas dalam box eksklusif yang aman untuk pengiriman.</p>
            <p>— <strong>Pengembalian:</strong> Produk tidak dapat dikembalikan kecuali terdapat kerusakan saat diterima.</p>
          </div>
        </div>
      </div>

      <!-- RIGHT: Order Sidebar -->
      <aside class="pdp-sidebar animate-in" data-delay="2">
        <div class="pdp-sidebar-card">
          <h3 class="pdp-sidebar-title">Atur Jumlah dan Catatan</h3>

          <div class="pdp-sidebar-product">
            <img src="{{ asset($product->image) }}" alt="{{ $product->display_name }}" class="pdp-sidebar-img">
            <span class="pdp-sidebar-variant">{{ $product->display_name }}</span>
          </div>

          <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
            @csrf
            <input type="hidden" name="slug" value="{{ $product->slug }}">
            
            <div class="pdp-sidebar-qty">
              <div class="quantity-control">
                <button class="qty-btn" type="button" onclick="updateQty(-1)">−</button>
                <input type="number" class="qty-input" id="qtyInput" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                <button class="qty-btn" type="button" onclick="updateQty(1)">+</button>
              </div>
              <span class="pdp-sidebar-stock">Stok: <strong>{{ $product->stock > 0 ? $product->stock : 'Habis' }}</strong></span>
            </div>

            <div class="pdp-sidebar-subtotal">
              <span class="pdp-sidebar-subtotal-label">Subtotal</span>
              <span class="pdp-sidebar-subtotal-price" id="subtotalPrice">{{ $product->formatted_price }}</span>
            </div>

            @if($product->stock > 0)
            <button class="btn-primary pdp-btn-cart" type="submit" style="width:100%; justify-content:center;">+ Keranjang</button>
            <button class="pdp-btn-buy" type="button" onclick="buyNow()" style="width:100%; margin-top:8px;">Beli Langsung</button>
            @else
            <button class="btn-primary pdp-btn-cart" type="button" disabled style="width:100%; justify-content:center; opacity:0.5; cursor:not-allowed;">Stok Habis</button>
            @endif
          </form>
        </div>
      </aside>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  var basePrice = {{ $product->price }};
  var maxStock = {{ $product->stock }};
  var qtyInput = document.getElementById('qtyInput');
  var subtotalPrice = document.getElementById('subtotalPrice');

  function formatRupiah(number) {
    return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  function updateQty(change) {
    var current = parseInt(qtyInput.value) || 1;
    var next = current + change;
    if (next >= 1 && next <= maxStock) {
      qtyInput.value = next;
      subtotalPrice.innerText = formatRupiah(next * basePrice);
    }
  }

  qtyInput.addEventListener('change', function() {
    var val = parseInt(this.value) || 1;
    if(val < 1) val = 1;
    if(val > maxStock) val = maxStock;
    this.value = val;
    subtotalPrice.innerText = formatRupiah(val * basePrice);
  });

  function buyNow() {
    var form = document.getElementById('addToCartForm');
    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'buy_now';
    input.value = '1';
    form.appendChild(input);
    form.submit();
  }

  var tabDetail = document.getElementById('tabDetail');
  var tabInfo = document.getElementById('tabInfo');
  var contentDetail = document.getElementById('tabContentDetail');
  var contentInfo = document.getElementById('tabContentInfo');

  tabDetail.addEventListener('click', function() {
    tabDetail.classList.add('active');
    tabInfo.classList.remove('active');
    contentDetail.style.display = '';
    contentInfo.style.display = 'none';
  });

  tabInfo.addEventListener('click', function() {
    tabInfo.classList.add('active');
    tabDetail.classList.remove('active');
    contentInfo.style.display = '';
    contentDetail.style.display = 'none';
  });
</script>
@endpush
