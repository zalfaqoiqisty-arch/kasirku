<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiStokTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_stock_is_reduced_when_transaction_is_completed(): void
    {
        $kategori = Kategori::create(['name' => 'Makanan']);
        $produk = Produk::create([
            'name' => 'Roti',
            'kategori_id' => $kategori->id,
            'harga' => 91,
            'stok' => 10,
        ]);
        $transaksi = Transaksi::create([
            'user_id' => auth()->id(),
            'kasir_name' => auth()->user()->name,
            'total' => 182,
            'status' => 'pending',
        ]);
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'produk_name' => $produk->name,
            'qty' => 2,
            'subtotal' => 182,
        ]);

        $this->post('/admin/transaksi/selesai/'.$transaksi->id, ['dibayarkan' => 200000])
            ->assertRedirect('/admin/transaksi')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('produks', ['id' => $produk->id, 'stok' => 8]);
        $this->assertDatabaseHas('transaksis', [
            'id' => $transaksi->id,
            'status' => 'selesai',
            'bayar' => 200000,
            'kembalian' => 18000,
        ]);
    }

    public function test_completed_transaction_does_not_reduce_stock_twice(): void
    {
        $kategori = Kategori::create(['name' => 'Minuman']);
        $produk = Produk::create([
            'name' => 'Air Mineral',
            'kategori_id' => $kategori->id,
            'harga' => 91,
            'stok' => 10,
        ]);
        $transaksi = Transaksi::create([
            'user_id' => auth()->id(),
            'kasir_name' => auth()->user()->name,
            'total' => 91,
            'status' => 'pending',
        ]);
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'produk_name' => $produk->name,
            'qty' => 1,
            'subtotal' => 91,
        ]);

        $this->post('/admin/transaksi/selesai/'.$transaksi->id, ['dibayarkan' => 100000])
            ->assertRedirect('/admin/transaksi');

        $this->post('/admin/transaksi/selesai/'.$transaksi->id, ['dibayarkan' => 100000])
            ->assertSessionHasErrors('transaksi');

        $this->assertDatabaseHas('produks', ['id' => $produk->id, 'stok' => 9]);
    }

    public function test_insufficient_stock_rolls_back_all_stock_changes(): void
    {
        $kategori = Kategori::create(['name' => 'Snack']);
        $produkTersedia = Produk::create([
            'name' => 'Keripik',
            'kategori_id' => $kategori->id,
            'harga' => 91,
            'stok' => 10,
        ]);
        $produkKurang = Produk::create([
            'name' => 'Biskuit',
            'kategori_id' => $kategori->id,
            'harga' => 91,
            'stok' => 1,
        ]);
        $transaksi = Transaksi::create([
            'user_id' => auth()->id(),
            'kasir_name' => auth()->user()->name,
            'total' => 364,
            'status' => 'pending',
        ]);

        foreach ([$produkTersedia, $produkKurang] as $produk) {
            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'produk_id' => $produk->id,
                'produk_name' => $produk->name,
                'qty' => 2,
                'subtotal' => 182,
            ]);
        }

        $this->post('/admin/transaksi/selesai/'.$transaksi->id, ['dibayarkan' => 400000])
            ->assertSessionHasErrors('stok');

        $this->assertDatabaseHas('produks', ['id' => $produkTersedia->id, 'stok' => 10]);
        $this->assertDatabaseHas('produks', ['id' => $produkKurang->id, 'stok' => 1]);
        $this->assertDatabaseHas('transaksis', ['id' => $transaksi->id, 'status' => 'pending']);
    }

    public function test_underpayment_does_not_complete_transaction_or_reduce_stock(): void
    {
        $kategori = Kategori::create(['name' => 'Alat tulis']);
        $produk = Produk::create([
            'name' => 'Pensil',
            'kategori_id' => $kategori->id,
            'harga' => 91,
            'stok' => 10,
        ]);
        $transaksi = Transaksi::create([
            'user_id' => auth()->id(),
            'kasir_name' => auth()->user()->name,
            'total' => 182,
            'status' => 'pending',
        ]);
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'produk_name' => $produk->name,
            'qty' => 2,
            'subtotal' => 182,
        ]);

        $this->post('/admin/transaksi/selesai/'.$transaksi->id, ['dibayarkan' => 181999])
            ->assertSessionHasErrors('dibayarkan');

        $this->assertDatabaseHas('produks', ['id' => $produk->id, 'stok' => 10]);
        $this->assertDatabaseHas('transaksis', ['id' => $transaksi->id, 'status' => 'pending']);
    }
}
