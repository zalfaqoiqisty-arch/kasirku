<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminTransaksiController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Manajemen Transaksi',
            'transaksi' => Transaksi::paginate(10),
            'content' => 'admin/transaksi/index',
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'user_id' => Auth::id() ?? 1,
            'kasir_name' => Auth::user()?->name ?? 'Kasir',
            'total' => 0,
            'status' => 'pending',
        ];

        $transaksi = Transaksi::create($data);

        return redirect('/admin/transaksi/'.$transaksi->id.'/edit');
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $produk = Produk::all();
        $details = TransaksiDetail::where('transaksi_id', $id)->get();

        $data = [
            'title' => 'Transaksi #'.$transaksi->id,
            'transaksi' => $transaksi,
            'produk' => $produk,
            'details' => $details,
            'content' => 'admin/transaksi/create',
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        TransaksiDetail::where('transaksi_id', $id)->delete();
        Transaksi::where('id', $id)->delete();

        return redirect('/admin/transaksi')->with('success', 'Transaksi berhasil dihapus');
    }

    public function tambahDetail(Request $request)
    {
        $data = $request->validate([
            'transaksi_id' => ['required', 'integer', 'exists:transaksis,id'],
            'produk_id' => ['required', 'integer', 'exists:produks,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $transaksi = Transaksi::findOrFail($data['transaksi_id']);

        if ($transaksi->status === 'selesai') {
            throw ValidationException::withMessages([
                'transaksi' => 'Transaksi yang sudah selesai tidak dapat diubah.',
            ]);
        }

        $produk = Produk::findOrFail($data['produk_id']);
        $namaProduk = $produk->name ?? $produk->nama ?? $produk->nama_produk ?? 'Produk #'.$produk->id;
        $qty = (int) $data['qty'];
        $subtotal = $produk->harga * 1000 * $qty;

        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'produk_name' => $namaProduk,
            'qty' => $qty,
            'subtotal' => $subtotal,
        ]);

        $totalBaru = TransaksiDetail::where('transaksi_id', $transaksi->id)->sum('subtotal');
        $transaksi->update(['total' => $totalBaru]);

        return redirect('/admin/transaksi/'.$transaksi->id.'/edit');
    }

    public function hapusDetail(string $id)
    {
        $detail = TransaksiDetail::findOrFail($id);
        $transaksi = Transaksi::findOrFail($detail->transaksi_id);

        if ($transaksi->status === 'selesai') {
            throw ValidationException::withMessages([
                'transaksi' => 'Transaksi yang sudah selesai tidak dapat diubah.',
            ]);
        }

        $detail->delete();

        $totalBaru = TransaksiDetail::where('transaksi_id', $transaksi->id)->sum('subtotal');
        $transaksi->update(['total' => $totalBaru]);

        return redirect('/admin/transaksi/'.$transaksi->id.'/edit');
    }

    public function selesai(Request $request, string $id)
    {
        $request->validate([
            'dibayarkan' => ['sometimes', 'nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $id) {
            $transaksi = Transaksi::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($transaksi->status === 'selesai') {
                throw ValidationException::withMessages([
                    'transaksi' => 'Transaksi ini sudah selesai, stok tidak dikurangi lagi.',
                ]);
            }

            $details = TransaksiDetail::where('transaksi_id', $id)->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'transaksi' => 'Tambahkan minimal satu produk sebelum menyelesaikan transaksi.',
                ]);
            }

            $bayar = (int) str_replace('.', '', $request->input('dibayarkan') ?? 0);
            $total = (int) $transaksi->total;

            if ($bayar < $total) {
                throw ValidationException::withMessages([
                    'dibayarkan' => 'Nominal pembayaran kurang dari total belanja.',
                ]);
            }

            $qtyPerProduk = $details
                ->groupBy('produk_id')
                ->map(fn ($items) => (int) $items->sum('qty'));

            $produks = Produk::whereIn('id', $qtyPerProduk->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($qtyPerProduk as $produkId => $qty) {
                $produk = $produks->get($produkId);

                if (! $produk) {
                    throw ValidationException::withMessages([
                        'stok' => 'Salah satu produk sudah tidak tersedia.',
                    ]);
                }

                if ($produk->stok < $qty) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok {$produk->name} tersisa {$produk->stok}, sedangkan dibutuhkan {$qty}.",
                    ]);
                }
            }

            foreach ($qtyPerProduk as $produkId => $qty) {
                $produks->get($produkId)->decrement('stok', $qty);
            }

            $kembalian = max(0, $bayar - $total);

            $transaksi->update([
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'status' => 'selesai',
            ]);
        });

        return redirect('/admin/transaksi')->with('success', 'Transaksi berhasil diselesaikan');
    }

    public function struk(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $details = TransaksiDetail::where('transaksi_id', $id)->get();

        $data = [
            'title' => 'Struk Transaksi #'.$transaksi->id,
            'transaksi' => $transaksi,
            'details' => $details,
            'content' => 'admin/transaksi/struk',
        ];

        return view('admin.layouts.wrapper', $data);
    }
}
