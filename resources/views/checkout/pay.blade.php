@extends('layouts.app')
@section('title', 'Pembayaran — ChipsBrow')
@section('content')
<section class="order-section order-page" style="min-height:60vh;display:flex;align-items:center;">
  <div class="container" style="max-width:600px;text-align:center;">
    <div class="order-card" style="padding:40px;">
      <h2 style="color:var(--text-primary);margin-bottom:8px;">Pesanan Dibuat</h2>
      <p style="color:var(--text-secondary);margin-bottom:24px;">No. Pesanan: <strong style="color:var(--accent);">{{ $order->order_number }}</strong></p>
      <p style="color:var(--text-secondary);margin-bottom:8px;">Total: <strong style="color:var(--text-primary);">{{ $order->formatted_total }}</strong></p>
      <p style="color:var(--text-muted);margin-bottom:32px;font-size:0.9rem;">Klik tombol di bawah untuk membayar melalui Midtrans.</p>
      <button id="payButton" class="btn-primary" style="width:100%;padding:16px;font-size:1rem;">Bayar Sekarang &rarr;</button>
      <a href="{{ route('order.status', $order->order_number) }}" style="display:block;margin-top:16px;color:var(--text-secondary);font-size:0.85rem;">Lihat Status Pesanan &rarr;</a>
    </div>
  </div>
</section>
@endsection
@push('scripts')
<script src="https://app.{{ config('midtrans.is_production') ? '' : 'sandbox.' }}midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
<script>
document.getElementById('payButton').addEventListener('click', function() {
  snap.pay("{{ $snapToken }}", {
    onSuccess: function(result) { window.location.href = "/order-status/{{ $order->order_number }}?payment_success=1"; },
    onPending: function(result) { window.location.href = "/order-status/{{ $order->order_number }}"; },
    onError: function(result) { showToast("Pembayaran gagal. Silakan coba lagi.", 4000); },
    onClose: function() { showToast("Pembayaran belum selesai. Klik tombol untuk mencoba lagi.", 3000); }
  });
});
// Auto-trigger payment popup
document.addEventListener('DOMContentLoaded', function() {
  setTimeout(function() { document.getElementById('payButton').click(); }, 500);
});
</script>
@endpush
