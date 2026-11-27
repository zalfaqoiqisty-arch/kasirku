<div class="row p-2">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5><b>Pilih Produk</b></h5>
        <form action="/admin/transaksi/detail/tambah" method="POST">
          @csrf
          <input type="hidden" name="transaksi_id" value="{{ $transaksi->id }}">

          <div class="form-group">
            <label>Produk</label>
            <select name="produk_id" id="produk_id" class="form-control" required>
              <option value="">-- Pilih Produk --</option>
              @foreach($produk as $item)
                @php
                  $namaProduk = $item->name ?? $item->nama ?? $item->nama_produk ?? 'Produk #' . $item->id;
                @endphp
                <option value="{{ $item->id }}" data-harga="{{ $item->harga * 1000 }}" data-nama="{{ $namaProduk }}">
                  {{ $namaProduk }} - Rp {{ number_format($item->harga * 1000, 0, ',', '.') }}
                </option>
              @endforeach
            </select>
          </div>

          <input type="hidden" name="produk_name" id="produk_name">

          <div class="form-group">
            <label>Jumlah (Qty)</label>
            <input type="number" name="qty" id="qty" class="form-control" value="1" min="1" required>
          </div>

          <div class="form-group">
            <label>Subtotal</label>
            <input type="number" name="subtotal" id="subtotal" class="form-control" readonly>
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Item
          </button>
          <a href="/admin/transaksi" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5><b>Daftar Item & Pembayaran</b></h5>
        <table class="table table-bordered table-sm">
          <thead>
            <tr>
              <th>No</th>
              <th>Produk</th>
              <th>Qty</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($details as $detail)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $detail->produk_name }}</td>
              <td>{{ $detail->qty }}</td>
              <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
              <td>
                <form action="/admin/transaksi/detail/hapus/{{ $detail->id }}" method="POST" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Hapus item ini?')">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center">Belum ada produk. Pilih produk lalu klik Tambah Item.</td>
            </tr>
            @endforelse
          </tbody>
        </table>

        <form action="/admin/transaksi/selesai/{{ $transaksi->id }}" method="POST">
          @csrf
          <div class="form-group">
            <label>Total Belanja</label>
            <input type="number" id="total_belanja" class="form-control" value="{{ $transaksi->total }}" readonly>
          </div>

          <div class="form-group">
            <label>Dibayarkan</label>
            <input type="text" name="dibayarkan" id="dibayarkan" class="form-control" required value="0">
          </div>

          <div class="form-group">
            <label>Kembalian</label>
            <input type="text" id="kembalian" class="form-control" value="0" readonly>
          </div>

          <button type="submit" class="btn btn-success" @disabled($details->isEmpty())>
            <i class="fas fa-check"></i> Selesai Transaksi
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  const produkSelect = document.getElementById('produk_id');
  const qtyInput = document.getElementById('qty');
  const subtotalInput = document.getElementById('subtotal');
  const totalBelanjaInput = document.getElementById('total_belanja');
  const dibayarkanInput = document.getElementById('dibayarkan');
  const kembalianInput = document.getElementById('kembalian');

  function formatRupiah(angka) {
    return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
  }

  function hitungSubtotal() {
    const selected = produkSelect.selectedOptions[0];
    const harga = Number(selected?.dataset.harga || 0);
    const qty = Number(qtyInput.value || 0);
    const subtotal = harga * qty;
    subtotalInput.value = subtotal;

    // Sinkronkan subtotal ke Total Belanja di kanan sebelum disimpan
    totalBelanjaInput.value = subtotal;

    hitungKembalian();
  }

  function hitungKembalian() {
    const total = Number(totalBelanjaInput.value || 0);
    const bayar = Number(dibayarkanInput.value.replace(/\./g, '') || 0);
    const kembali = bayar - total;
    kembalianInput.value = kembali >= 0 ? formatRupiah(kembali) : 'Rp 0';
  }

  produkSelect.addEventListener('change', hitungSubtotal);
  qtyInput.addEventListener('input', hitungSubtotal);
  dibayarkanInput.addEventListener('input', hitungKembalian);

  hitungSubtotal();
  hitungKembalian();
</script>