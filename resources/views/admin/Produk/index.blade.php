<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="/admin/produk/create" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Produk</a>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>GAMBAR</th>
                                <th>NAMA PRODUK</th>
                                <th>KATEGORI</th>
                                <th>HARGA</th>
                                <th>STOK</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($item->gambar)
                                        <img src="/{{ $item->gambar }}" width="80px" class="img-thumbnail" alt="">
                                    @else
                                        <span class="badge badge-secondary">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->kategori->name ?? '-' }}</td>
                                <td>Rp {{ number_format($item->harga * 1000, 0, ',', '.') }}</td>
                                <td>{{ $item->stok }}</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="/admin/produk/{{ $item->id }}/edit" class="btn btn-warning btn-sm mr-2"><i class="fas fa-edit"></i> Edit</a>
                                        <form action="/admin/produk/{{ $item->id }}" method="POST">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i> Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-2">
                    {{ $produk->links() }}
                </div>
            </div>
        </div>
    </div>
</div>