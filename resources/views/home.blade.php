@extends('layouts.app')
@section('title', 'ChipsBrow')
@section('is_home', true)
@section('content')
<section class="hero" id="hero">
  <div class="container">
    <div class="hero-content">
      <p class="hero-tagline animate-in">Handcrafted with Love</p>
      <h1 class="hero-title animate-in" data-delay="1">Brownies yang<br>Bikin Kamu<br><em>Ketagihan</em></h1>
      <p class="hero-desc animate-in" data-delay="2">Chips Brownies premium dengan chocolate chips berkualitas tinggi, tekstur fudgy yang sempurna, dan rasa cokelat autentik yang meleleh di setiap gigitan.</p>
      <div class="hero-actions animate-in" data-delay="3">
        <a href="{{ route('store') }}" class="btn-primary">Pesan Sekarang &rarr;</a>
        <a href="#products" class="btn-secondary">Lihat Menu</a>
      </div>
      <div class="hero-stats animate-in" data-delay="4">
        <div class="hero-stat"><div class="stat-value">5K+</div><div class="stat-label">Box Terjual</div></div>
        <div class="hero-stat"><div class="stat-value">4.9</div><div class="stat-label">Rating</div></div>
        <div class="hero-stat"><div class="stat-value">100%</div><div class="stat-label">Premium Cocoa</div></div>
      </div>
    </div>
    <div class="hero-visual animate-in" data-delay="2">
      <div class="hero-image-wrapper">
        <img src="{{ asset('images/hero.png') }}" alt="ChipsBrow Premium Chip Brownies" id="heroImg">
        <span class="hero-image-badge">Best Seller</span>
        <div class="hero-image-label">ChipsBrow — Premium Brownies & Cookies</div>
      </div>
    </div>
  </div>
</section>

<section class="products" id="products">
  <div class="container">
    <div class="section-header">
      <p class="section-label animate-in">Our Menu</p>
      <h2 class="section-title animate-in" data-delay="1">Produk <em>ChipsBrow</em></h2>
      <p class="section-subtitle animate-in" data-delay="2">Dibuat dengan resep rahasia dan bahan premium untuk pengalaman rasa yang tak terlupakan</p>
    </div>
    @php $chipsbrow = $products->where('name','ChipsBrow'); $cookies = $products->where('name','Brown Sugar Mini Cookies')->first(); @endphp
    <div class="product-featured animate-in" data-delay="1" id="product-chipsbrow">
      <div class="product-featured-img">
        <img src="{{ asset($chipsbrow->first()->image) }}" alt="ChipsBrow">
        <span class="product-card-tag">Best Seller</span>
      </div>
      <div class="product-featured-body">
        <p class="product-featured-label">Signature Brownies</p>
        <h3 class="product-featured-name">ChipsBrow</h3>
        <p class="product-featured-desc">Classic dark chocolate brownie dengan premium chocolate chips yang melimpah. Tekstur fudgy sempurna dengan lapisan cokelat autentik yang meleleh di setiap gigitan.</p>
        <ul class="product-featured-details">
          <li>Premium Belgian chocolate</li>
          <li>Chocolate chips berkualitas tinggi</li>
          <li>Tanpa bahan pengawet</li>
          <li>Tersedia: Kecil (30gr) — Rp 5.000 &amp; Besar (110gr) — Rp 21.000</li>
        </ul>
        <div class="product-featured-footer">
          <span class="product-featured-price">Mulai Rp 5.000</span>
          <a href="{{ route('store') }}" class="btn-primary">Pesan Sekarang &rarr;</a>
        </div>
      </div>
    </div>
    @if($cookies)
    <div class="product-featured animate-in" data-delay="2" id="product-cookies" style="margin-top: 36px;">
      <div class="product-featured-img">
        <img src="{{ asset($cookies->image) }}" alt="Brown Sugar Mini Cookies">
        <span class="product-card-tag">New</span>
      </div>
      <div class="product-featured-body">
        <p class="product-featured-label">Premium Cookies</p>
        <h3 class="product-featured-name">Brown Sugar Mini Cookies</h3>
        <p class="product-featured-desc">Mini cookies dengan brown sugar yang renyah di luar, chewy di dalam. Perfect snack untuk menemani harimu dengan rasa manis yang autentik.</p>
        <ul class="product-featured-details">
          <li>Brown sugar premium</li>
          <li>Renyah di luar, chewy di dalam</li>
          <li>Tanpa bahan pengawet</li>
          <li>Ukuran: 80gr</li>
        </ul>
        <div class="product-featured-footer">
          <span class="product-featured-price">Rp 10.000 <small>/ pack</small></span>
          <a href="{{ route('store') }}" class="btn-primary">Pesan Sekarang &rarr;</a>
        </div>
      </div>
    </div>
    @endif
  </div>
</section>

<section class="features" id="features">
  <div class="container">
    <div class="section-header">
      <p class="section-label animate-in">Why ChipsBrow?</p>
      <h2 class="section-title animate-in" data-delay="1">Kenapa Harus <em>ChipsBrow</em>?</h2>
      <p class="section-subtitle animate-in" data-delay="2">Kami bukan sekadar brownies biasa — setiap potong adalah karya seni dari dapur kami</p>
    </div>
    <div class="features-grid">
      <div class="feature-card animate-in" data-delay="1"><div class="feature-icon">&#10022;</div><h3 class="feature-title">Premium Ingredients</h3><p class="feature-desc">100% cokelat Belgia premium dan chocolate chips berkualitas tinggi. Tanpa bahan pengawet atau perasa buatan.</p></div>
      <div class="feature-card animate-in" data-delay="2"><div class="feature-icon">&#9678;</div><h3 class="feature-title">Handcrafted Daily</h3><p class="feature-desc">Setiap batch dibuat fresh setiap hari dengan tangan penuh cinta. Dijamin selalu baru dan tidak pakai stok lama.</p></div>
      <div class="feature-card animate-in" data-delay="3"><div class="feature-icon">&#9635;</div><h3 class="feature-title">Packaging Premium</h3><p class="feature-desc">Dikemas dalam box eksklusif yang cocok untuk hadiah, hampers, atau dimakan sendiri. Tampil elegan di setiap momen.</p></div>
    </div>
  </div>
</section>

<section class="testimonials" id="testimonials">
  <div class="container">
    <div class="section-header">
      <p class="section-label animate-in">Testimonials</p>
      <h2 class="section-title animate-in" data-delay="1">Kata Mereka tentang <em>ChipsBrow</em></h2>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card animate-in" data-delay="1"><div class="testimonial-stars">&#9733; &#9733; &#9733; &#9733; &#9733;</div><p class="testimonial-text">"Brownies terenak yang pernah aku coba! Teksturnya fudgy banget dan chocolate chips-nya melimpah. Udah repeat order 3x!"</p><div class="testimonial-author"><div class="testimonial-avatar">A</div><div><div class="testimonial-name">Aisyah R.</div><div class="testimonial-role">Pelanggan Setia</div></div></div></div>
      <div class="testimonial-card animate-in" data-delay="2"><div class="testimonial-stars">&#9733; &#9733; &#9733; &#9733; &#9733;</div><p class="testimonial-text">"Beli buat hampers lebaran, semua saudara pada suka! Packagingnya cantik banget, rasanya juga premium. Worth the price!"</p><div class="testimonial-author"><div class="testimonial-avatar">D</div><div><div class="testimonial-name">Dimas P.</div><div class="testimonial-role">Corporate Order</div></div></div></div>
      <div class="testimonial-card animate-in" data-delay="3"><div class="testimonial-stars">&#9733; &#9733; &#9733; &#9733; &#9733;</div><p class="testimonial-text">"Tekstur fudgy-nya beneran premium, beda dari brownies lain. Chocolate chips-nya juga kerasa banget. Pasti repeat order!"</p><div class="testimonial-author"><div class="testimonial-avatar">S</div><div><div class="testimonial-name">Sarah K.</div><div class="testimonial-role">Food Blogger</div></div></div></div>
    </div>
  </div>
</section>

<section class="cta-section" id="cta">
  <div class="container">
    <div class="cta-box animate-in">
      <h2 class="cta-title">Siap Coba <em>ChipsBrow</em>?</h2>
      <p class="cta-desc">Pesan sekarang dan rasakan brownies premium yang bikin kamu ketagihan. Free delivery untuk area Jabodetabek!</p>
      <div class="cta-actions">
        <a href="{{ route('store') }}" class="btn-primary">Pesan Sekarang &rarr;</a>
        <a href="#products" class="btn-secondary">Lihat Menu</a>
      </div>
    </div>
  </div>
</section>
@endsection
