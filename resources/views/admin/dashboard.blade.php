@extends('layouts.admin')
@section('title', 'Admin Dashboard — ChipsBrow')

@section('content')
<!-- Tab Navigation -->
<nav class="admin-tabs" id="adminTabs">
  <button class="admin-tab active" data-tab="dashboard">Dashboard</button>
  <button class="admin-tab" data-tab="inventory">Stok Produk</button>
  <button class="admin-tab" data-tab="orders">Pesanan</button>
  <button class="admin-tab" data-tab="customers">Pelanggan</button>
</nav>

<!-- Content -->
<main class="admin-content">

  <!-- ========== TAB: Dashboard ========== -->
  <section class="admin-panel active" id="panelDashboard">
    <div class="kpi-grid">
      <div class="kpi-card">
        <p class="kpi-label">TOTAL PENDAPATAN</p>
        <h2 class="kpi-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
      </div>
      <div class="kpi-card">
        <p class="kpi-label">TOTAL PESANAN</p>
        <h2 class="kpi-value">{{ $totalOrders }}</h2>
      </div>
      <div class="kpi-card">
        <p class="kpi-label">RATA-RATA PESANAN</p>
        <h2 class="kpi-value">Rp {{ number_format($avgOrder, 0, ',', '.') }}</h2>
      </div>
      <div class="kpi-card">
        <p class="kpi-label">TOTAL PELANGGAN</p>
        <h2 class="kpi-value">{{ $totalCustomers }}</h2>
      </div>
    </div>

    <!-- Status Summary -->
    <div class="status-summary">
      <div class="status-card">
        <div class="status-card-count clr-pending">{{ $statusCounts['pending'] ?? 0 }}</div>
        <div class="status-card-label">MENUNGGU</div>
      </div>
      <div class="status-card">
        <div class="status-card-count clr-completed">{{ $statusCounts['paid'] ?? 0 }}</div>
        <div class="status-card-label">DIBAYAR</div>
      </div>
      <div class="status-card">
        <div class="status-card-count clr-processing">{{ $statusCounts['processing'] ?? 0 }}</div>
        <div class="status-card-label">DIPROSES</div>
      </div>
      <div class="status-card">
        <div class="status-card-count clr-shipped">{{ $statusCounts['shipped'] ?? 0 }}</div>
        <div class="status-card-label">DIKIRIM</div>
      </div>
    </div>

    <!-- Product Sales Chart -->
    <div class="admin-chart-section">
      <h3 class="admin-chart-title">Penjualan Produk</h3>
      <div class="chart-bars">
        @php $i = 1; @endphp
        @foreach($productSales as $sale)
        <div class="chart-bar-row">
            <div class="chart-bar-label">{{ $sale['name'] }}</div>
            <div class="chart-bar-track">
                @php $w = min(100, max(5, $sale['sold'] * 5)); @endphp
                <div class="chart-bar-fill bar-{{ ($i % 3) + 1 }}" style="width: {{ $w }}%">{{ $sale['sold'] }} terjual</div>
            </div>
        </div>
        @php $i++; @endphp
        @endforeach
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h3 class="admin-table-title">Pesanan Terbaru</h3>
      </div>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID Pesanan</th>
            <th>Pelanggan</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($recentOrders as $order)
          <tr>
            <td><strong>{{ $order->order_number }}</strong></td>
            <td>{{ $order->customer_name }}</td>
            <td>{{ $order->formatted_total }}</td>
            <td>
              @if(in_array($order->status, ['pending', 'expired']))
                <span class="order-badge badge-pending">{{ $order->status_label }}</span>
              @elseif($order->status == 'paid' || $order->status == 'completed')
                <span class="order-badge badge-completed">{{ $order->status_label }}</span>
              @elseif($order->status == 'processing')
                <span class="order-badge badge-processing">{{ $order->status_label }}</span>
              @elseif($order->status == 'shipped')
                <span class="order-badge badge-shipped">{{ $order->status_label }}</span>
              @else
                <span class="order-badge badge-pending">{{ $order->status_label }}</span>
              @endif
            </td>
            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
            <td>
              <a href="{{ route('admin.order.show', $order->id) }}" class="admin-logout-btn" style="text-decoration: none; display: inline-block;">Detail</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- ========== TAB: Inventory ========== -->
  <section class="admin-panel" id="panelInventory">
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h3 class="admin-table-title">Manajemen Stok Produk</h3>
      </div>
      <table class="admin-table">
        <thead>
          <tr>
            <th>Produk</th>
            <th>Varian</th>
            <th>Berat</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $prod)
          <tr>
            <td><strong>{{ $prod->name }}</strong></td>
            <td>{{ $prod->variant ?? '-' }}</td>
            <td>{{ $prod->weight }}</td>
            <td>{{ $prod->formatted_price }}</td>
            <td>
              <form action="{{ route('admin.stock') }}" method="POST" class="stock-control" onsubmit="return confirm('Yakin ingin memperbarui stok {{ $prod->name }}?');">
                @csrf
                @method('PATCH')
                <input type="hidden" name="product_id" value="{{ $prod->id }}">
                <button type="button" class="stock-btn" onclick="var inp = this.parentElement.querySelector('.stock-input'); inp.value = Math.max(0, parseInt(inp.value) - 1); this.parentElement.querySelector('.btn-save-stock').style.display = 'inline-block';">&minus;</button>
                <input type="number" name="stock" value="{{ $prod->stock }}" class="stock-input" oninput="this.parentElement.querySelector('.btn-save-stock').style.display = 'inline-block';" style="width: 70px;">
                <button type="button" class="stock-btn" onclick="var inp = this.parentElement.querySelector('.stock-input'); inp.value = parseInt(inp.value) + 1; this.parentElement.querySelector('.btn-save-stock').style.display = 'inline-block';">&plus;</button>
                <button type="submit" class="btn-primary btn-save-stock" style="display:none; padding: 6px 12px; font-size: 0.8rem; margin-left: 8px; min-width: auto;">Simpan</button>
              </form>
            </td>
            <td>
              @if($prod->stock > 10)
                <span class="stock-status stock-ok">Tersedia</span>
              @elseif($prod->stock > 0)
                <span class="stock-status stock-low">Menipis</span>
              @else
                <span class="stock-status stock-out">Habis</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- ========== TAB: Orders ========== -->
  <section class="admin-panel" id="panelOrders">
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h3 class="admin-table-title">Semua Pesanan</h3>
      </div>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID Pesanan</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Pembayaran</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($allOrders as $order)
          <tr>
            <td><strong>{{ $order->order_number }}</strong></td>
            <td>{{ $order->created_at->format('d M Y') }}</td>
            <td>
              <div>{{ $order->customer_name }}</div>
              <div style="font-size:0.75rem;color:var(--text-muted)">{{ $order->customer_phone }}</div>
            </td>
            <td>{{ strtoupper($order->payment_method) }}</td>
            <td>{{ $order->formatted_total }}</td>
            <td>
              @if(in_array($order->status, ['pending', 'expired']))
                <span class="order-badge badge-pending">{{ $order->status_label }}</span>
              @elseif($order->status == 'paid' || $order->status == 'completed')
                <span class="order-badge badge-completed">{{ $order->status_label }}</span>
              @elseif($order->status == 'processing')
                <span class="order-badge badge-processing">{{ $order->status_label }}</span>
              @elseif($order->status == 'shipped')
                <span class="order-badge badge-shipped">{{ $order->status_label }}</span>
              @else
                <span class="order-badge badge-pending">{{ $order->status_label }}</span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.order.show', $order->id) }}" class="admin-logout-btn" style="text-decoration: none; display: inline-block;">Detail</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- ========== TAB: Customers ========== -->
  <section class="admin-panel" id="panelCustomers">
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h3 class="admin-table-title">Daftar Pelanggan Terdaftar</h3>
      </div>
      <table class="admin-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Tanggal Daftar</th>
          </tr>
        </thead>
        <tbody>
          @foreach($customers as $idx => $c)
          <tr>
            <td>{{ $idx + 1 }}</td>
            <td><strong>{{ $c->name }}</strong></td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->phone }}</td>
            <td>{{ $c->created_at->format('d M Y') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- ========== Order Detail Modal ========== -->
  <div class="modal-overlay" id="orderDetailModal">
    <div class="modal-card">
      <button class="modal-close" onclick="closeOrderModal()">&times;</button>
      <h2 class="modal-title" id="modalOrderNumber">Detail Pesanan</h2>
      
      <div class="modal-row">
        <span class="modal-row-label">Pelanggan</span>
        <span class="modal-row-value" id="modalCustomerName"></span>
      </div>
      <div class="modal-row">
        <span class="modal-row-label">No. Telepon</span>
        <span class="modal-row-value" id="modalCustomerPhone"></span>
      </div>
      <div class="modal-row" style="align-items: flex-start;">
        <span class="modal-row-label">Alamat Pengiriman</span>
        <span class="modal-row-value" id="modalAddress" style="text-align: right; max-width: 65%;"></span>
      </div>
      <div class="modal-row" style="align-items: flex-start; border-bottom: none;">
        <span class="modal-row-label">Catatan</span>
        <span class="modal-row-value" id="modalNotes" style="text-align: right; max-width: 65%;"></span>
      </div>
    </div>
  </div>

</main>

<script>
  // Modal logic forced into global scope directly
  window.openOrderModal = function(btn) {
    try {
      document.getElementById('modalOrderNumber').innerText = 'Pesanan ' + (btn.getAttribute('data-order') || '-');
      document.getElementById('modalCustomerName').innerText = btn.getAttribute('data-name') || '-';
      document.getElementById('modalCustomerPhone').innerText = btn.getAttribute('data-phone') || '-';
      document.getElementById('modalAddress').innerText = btn.getAttribute('data-address') || '-';
      
      var notes = btn.getAttribute('data-notes');
      document.getElementById('modalNotes').innerText = notes && notes !== '' ? notes : '-';
      
      var modal = document.getElementById('orderDetailModal');
      if (modal) {
        modal.classList.add('show');
        modal.style.display = 'flex'; // Force display just in case CSS is cached
      } else {
        alert("Modal element not found!");
      }
    } catch (e) {
      alert("Error: " + e.message);
    }
  };

  window.closeOrderModal = function() {
    var modal = document.getElementById('orderDetailModal');
    if (modal) {
      modal.classList.remove('show');
      modal.style.display = 'none';
    }
  };

  // Close modal when clicking outside
  document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('orderDetailModal');
    if (modal) {
      modal.addEventListener('click', function(e) {
        if (e.target === this) {
          window.closeOrderModal();
        }
      });
    }
  });
</script>

@endsection

@push('scripts')
<script>
  var tabs = document.querySelectorAll('.admin-tab');
  var panels = document.querySelectorAll('.admin-panel');

  tabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      tabs.forEach(function(t) { t.classList.remove('active'); });
      panels.forEach(function(p) { p.classList.remove('active'); });
      tab.classList.add('active');
      var panelId = 'panel' + tab.dataset.tab.charAt(0).toUpperCase() + tab.dataset.tab.slice(1);
      var panel = document.getElementById(panelId);
      if (panel) panel.classList.add('active');
    });
  });
</script>
@endpush
