<div class="row p-2">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <h5><b>{{ $title }}</b></h5>
        <a href="/admin/transaksi/create" class="btn btn-primary mb-2">
          <i class="fas fa-plus"></i> Tambah
        </a>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>ID User</th>
              <th>Total</th>
              <th>Kasir</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($transaksi as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $item->user_id }}</td>
              <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
              <td>{{ $item->kasir_name }}</td>
              <td>
                <span class="badge badge-{{ $item->status == 'selesai' ? 'success' : 'warning' }}">
                  {{ $item->status }}
                </span>
              </td>
              <td>
                <div class="d-flex">
                  <a href="/admin/transaksi/{{ $item->id }}/edit" class="btn btn-info btn-sm">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="/admin/transaksi/{{ $item->id }}/struk" class="btn btn-secondary btn-sm ml-1" title="Lihat / Cetak Struk">
                    <i class="fas fa-receipt"></i>
                  </a>
                  <form action="/admin/transaksi/{{ $item->id }}" method="POST" class="ml-1">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="d-flex justify-content-center">
          {{ $transaksi->links() }}
        </div>
      </div>
    </div>
  </div>
</div>