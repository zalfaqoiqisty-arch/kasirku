<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($produk) ? '/admin/produk/' . $produk->id : '/admin/produk' }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if (isset($produk))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="">Nama Produk</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Produk" value="{{ isset($produk) ? $produk->name : old('name') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="">Kategori</label>
                        <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $item)
                                <option value="{{ $item->id }}" {{ isset($produk) && $produk->kategori_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="">Harga (ribuan)</label>
                        <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" placeholder="Contoh: 34 untuk Rp 34.000" value="{{ isset($produk) ? $produk->harga : old('harga') }}">
                        <small class="form-text text-muted">Masukkan 34 untuk harga Rp 34.000.</small>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="">Stok</label>
                        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" placeholder="Stok" value="{{ isset($produk) ? $produk->stok : old('stok') }}">
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="">Gambar</label>
                        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if (isset($produk) && $produk->gambar)
                            <img src="/{{ $produk->gambar }}" width="100px" class="mt-2 img-thumbnail" alt="">
                        @endif
                    </div>

                    <a href="/admin/produk" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>