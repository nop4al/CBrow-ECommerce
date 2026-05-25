@extends('layouts.admin')
@section('title', 'Detail Pesanan — ChipsBrow')

@section('content')
<div style="padding: 32px; max-width: 1280px; margin: 0 auto;">
  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; color: var(--text-primary);">Detail Pesanan #{{ $order->order_number }}</h1>
    <a href="{{ route('admin.dashboard') }}" class="admin-logout-btn" style="text-decoration: none;">&larr; Kembali</a>
  </div>

  <div style="display: grid; grid-template-columns: 1fr 350px; gap: 24px;">
    <!-- Kiri: Detail -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
      
      <!-- Info Pelanggan -->
      <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 24px;">
        <h2 style="font-size: 1rem; color: var(--text-primary); margin-bottom: 16px; border-bottom: 1px solid var(--border); padding-bottom: 12px;">Informasi Pelanggan</h2>
        <div style="display: grid; grid-template-columns: 140px 1fr; gap: 12px; font-size: 0.9rem; color: var(--text-secondary);">
          <div>Nama</div><div style="color: var(--text-primary); font-weight: 500;">{{ $order->customer_name }}</div>
          <div>Telepon</div><div style="color: var(--text-primary); font-weight: 500;">{{ $order->customer_phone }}</div>
          <div>Email</div><div style="color: var(--text-primary); font-weight: 500;">{{ $order->customer_email ?? '-' }}</div>
          <div>Alamat Pengiriman</div><div style="color: var(--text-primary); font-weight: 500;">{!! nl2br(e($order->shipping_address)) !!}</div>
          <div>Catatan Pembeli</div><div style="color: var(--text-primary); font-weight: 500;">{!! nl2br(e($order->notes ?? '-')) !!}</div>
        </div>
      </div>

      <!-- Item Pesanan -->
      <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 24px;">
        <h2 style="font-size: 1rem; color: var(--text-primary); margin-bottom: 16px; border-bottom: 1px solid var(--border); padding-bottom: 12px;">Item Pesanan</h2>
        <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
          <thead>
            <tr>
              <th style="text-align: left; padding-bottom: 12px; color: var(--text-muted); font-weight: 500;">Produk</th>
              <th style="text-align: center; padding-bottom: 12px; color: var(--text-muted); font-weight: 500;">Qty</th>
              <th style="text-align: right; padding-bottom: 12px; color: var(--text-muted); font-weight: 500;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
            <tr style="border-top: 1px solid var(--border);">
              <td style="padding: 12px 0; color: var(--text-primary);">
                {{ $item->product_name }}
                @if($item->product_variant) <span style="color: var(--text-muted); font-size: 0.8rem;"><br>Varian: {{ $item->product_variant }}</span> @endif
              </td>
              <td style="text-align: center; padding: 12px 0; color: var(--text-secondary);">{{ $item->quantity }}</td>
              <td style="text-align: right; padding: 12px 0; color: var(--text-primary); font-weight: 500;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr style="border-top: 1px dashed var(--border);">
              <td colspan="2" style="text-align: right; padding: 16px 0 0; color: var(--text-muted); font-weight: 500;">Total Pesanan</td>
              <td style="text-align: right; padding: 16px 0 0; color: var(--accent); font-weight: 600; font-size: 1.1rem;">{{ $order->formatted_total }}</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>

    <!-- Kanan: Status & Aksi -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
      
      <!-- Box Ubah Status -->
      <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 24px;">
        <h2 style="font-size: 1rem; color: var(--text-primary); margin-bottom: 16px; border-bottom: 1px solid var(--border); padding-bottom: 12px;">Ubah Status</h2>
        
        <form action="{{ route('admin.order-status') }}" method="POST">
          @csrf
          @method('PATCH')
          <input type="hidden" name="order_id" value="{{ $order->id }}">
          
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 8px;">Status Saat Ini</label>
            <select name="status" style="width: 100%; padding: 10px 12px; background: var(--bg-secondary); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--text-primary); font-family: var(--font-body); font-size: 0.9rem; cursor: pointer;">
              <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
              <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Dibayar (Paid)</option>
              <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses (Processing)</option>
              <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim (Shipped)</option>
              <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
              <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Gagal (Failed)</option>
              <option value="expired" {{ $order->status == 'expired' ? 'selected' : '' }}>Kedaluwarsa (Expired)</option>
            </select>
          </div>
          
          <button type="submit" class="btn-primary" style="width: 100%; padding: 10px; font-size: 0.9rem;">Simpan Status</button>
        </form>
      </div>

      <!-- Info Tambahan -->
      <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 24px;">
        <h2 style="font-size: 1rem; color: var(--text-primary); margin-bottom: 16px; border-bottom: 1px solid var(--border); padding-bottom: 12px;">Info Sistem</h2>
        <div style="display: grid; grid-template-columns: 100px 1fr; gap: 12px; font-size: 0.85rem; color: var(--text-secondary);">
          <div>Tanggal Order</div><div style="color: var(--text-primary);">{{ $order->created_at->format('d M Y, H:i') }}</div>
          <div>Metode Bayar</div><div style="color: var(--text-primary); text-transform: uppercase;">{{ $order->payment_method }}</div>
          <div>Last Update</div><div style="color: var(--text-primary);">{{ $order->updated_at->format('d M Y, H:i') }}</div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
