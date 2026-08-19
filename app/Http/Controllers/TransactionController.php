<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();
        return view('transactions.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bayar' => 'required|numeric',
            'cart'  => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            foreach ($request->cart as $item) {
                $totalHarga += $item['subtotal'];
            }

            if ($request->bayar < $totalHarga) {
                return back()->with('error', 'Pembayaran kurang dari total belanja!');
            }

            $transaction = Transaction::create([
                'no_transaksi' => 'TRX-' . time(),
                'total_harga'  => $totalHarga,
                'bayar'        => $request->bayar,
                'kembalian'    => $request->bayar - $totalHarga,
            ]);

            foreach ($request->cart as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item['product_id'],
                    'jumlah'         => $item['jumlah'],
                    'subtotal'       => $item['subtotal'],
                ]);

                // Potong Stok Produk
                $product = Product::find($item['product_id']);
                $product->decrement('stok', $item['jumlah']);
            }

            DB::commit();
            return redirect()->route('transactions.show', $transaction->id)->with('success', 'Transaksi Berhasil!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $transaction = Transaction::with('details.product')->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }
}