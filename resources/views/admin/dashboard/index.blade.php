<div class="container-fluid dashboard-page">
    <section class="dashboard-welcome">
        <div class="welcome-content">
            <span class="dashboard-eyebrow"><i class="fas fa-water"></i> KasirKu Workspace</span>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Selamat datang di Dashboard KasirKu. Pantau kategori, produk, transaksi, dan omzet toko dalam satu tampilan.</p>
            <span class="welcome-pill"><i class="fas fa-chart-line"></i> Insight bisnis lebih sederhana</span>
        </div>
    </section>

    <div class="row stat-grid">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card stat-card--deep">
                <div class="card-body">
                    <div class="stat-label">Total Kategori</div>
                    <h2 class="stat-value">{{ $totalKategori }}</h2>
                    <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card stat-card--blue">
                <div class="card-body">
                    <div class="stat-label">Total Produk</div>
                    <h2 class="stat-value">{{ $totalProduk }}</h2>
                    <div class="stat-icon"><i class="fas fa-boxes"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card stat-card--aqua">
                <div class="card-body">
                    <div class="stat-label">Total Transaksi</div>
                    <h2 class="stat-value">{{ $totalTransaksi }}</h2>
                    <div class="stat-icon"><i class="fas fa-receipt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card stat-card--ocean">
                <div class="card-body">
                    <div class="stat-label">Omzet</div>
                    <h2 class="stat-value stat-value--money">Rp {{ number_format($omzet, 0, ',', '.') }}</h2>
                    <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-section">
        <div class="card-header">
            <div>
                <span class="section-kicker">Aktivitas Terbaru</span>
                <h2 class="section-title">Transaksi Terbaru</h2>
            </div>
            <a href="/admin/transaksi" class="btn btn-ocean btn-sm">
                Lihat semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Kasir</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $t)
                        <tr>
                            <td><strong>#{{ $t->id }}</strong></td>
                            <td>{{ $t->kasir_name ?? '-' }}</td>
                            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td><strong>Rp {{ number_format($t->total, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge bg-{{ $t->status === 'selesai' ? 'success' : 'warning' }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
