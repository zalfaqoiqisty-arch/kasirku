<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card struk-card shadow">
      <div class="card-body p-4" id="area-struk">
        <!-- Header toko -->
        <div class="text-center mb-4">
          <div class="struk-header bg-primary text-white rounded p-3 mb-3 d-inline-block">
            <h5 class="mb-0"><i class="fas fa-store me-2"></i> TOKO KASIRKU</h5>
          </div>
          <p class="mb-0 small text-muted">Jl. Contoh No. 123, Kota Raya &bull; Telp: 0812-3456-7890</p>
          <p class="mb-0 small text-muted">www.kasirku.id &bull; Terima kasih telah berbelanja</p>
        </div>

        <!-- Info transaksi -->
        <div class="row mb-3">
          <div class="col-6">
            <small class="text-muted d-block">No. Struk</small>
            <span class="fw-bold">#{{ $transaksi->id }}</span>
          </div>
          <div class="col-6 text-end">
            <small class="text-muted d-block">Tanggal</small>
            <span class="fw-bold">{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
          </div>
        </div>
        <div class="mb-3">
          <small class="text-muted d-block">Kasir</small>
          <span class="fw-bold d-block">{{ $transaksi->kasir_name ?? '-' }}</span>
        </div>

        <hr class="my-3">

        <!-- Tabel item -->
        <table class="table table-sm table-borderless mb-0">
          <thead class="text-muted small">
            <tr>
              <th>Produk</th>
              <th class="text-center">Qty</th>
              <th class="text-end">Harga Satuan</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($details as $detail)
              @php($satuan = $detail->qty > 0 ? round($detail->subtotal / $detail->qty) : 0)
            <tr>
              <td class="align-middle">{{ $detail->produk_name }}</td>
              <td class="text-center align-middle">{{ $detail->qty }}</td>
              <td class="text-end align-middle">Rp {{ number_format($satuan, 0, ',', '.') }}</td>
              <td class="text-end align-middle fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>

        <hr class="my-3">

        <!-- Total -->
        <div class="d-flex justify-content-between fw-bold mb-2">
          <span>Total Belanja</span>
          <span class="text-primary fs-5">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between mb-2 text-muted small">
          <span>Dibayarkan</span>
          <span>Rp {{ number_format($transaksi->bayar ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between mb-2 fw-bold">
          <span>Kembalian</span>
          <span class="text-success">Rp {{ number_format($transaksi->kembalian ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between mb-3 text-muted small">
          <span>Status</span>
          <span class="badge bg-{{ $transaksi->status === 'selesai' ? 'success' : 'warning' }}">{{ ucfirst($transaksi->status) }}</span>
        </div>

        <div class="text-center mt-4 pt-3 border-top">
          <small class="text-muted d-block mb-1">Terima kasih telah berbelanja!</small>
          <small class="text-muted">Struk komputer, tidak memerlukan tanda tangan.</small>
        </div>

        <!-- Tombol aksi -->
        <div class="d-grid gap-2 d-print-none mt-4">
          <button type="button" onclick="window.print()" class="btn btn-primary btn-lg">
            <i class="fas fa-print me-2"></i> Cetak Struk
          </button>
          <a href="/admin/transaksi" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Transaksi
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  @media print {
    body { background: #fff !important; }
    .main-sidebar, .main-header, .main-footer, .d-print-none {
      display: none !important;
    }
    .content-wrapper {
      margin-left: 0 !important;
      padding: 0 !important;
      background: #fff !important;
    }
    .card { box-shadow: none !important; border: none !important; }
    .struk-card { border: 2px solid #000 !important; border-radius: 0 !important; }
    .struk-header { box-shadow: none !important; }
  }
  .struk-card { border-radius: 14px; border: 1px solid #e2e8f0; overflow: hidden; }
  .struk-header { box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-radius: 10px !important; }
  .badge { border-radius: 10px; font-weight: 600; }
</style>