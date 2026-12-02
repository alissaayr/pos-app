<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        return view('kasir', ['products' => Product::orderBy('name')->get()]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'paid' => 'required|numeric|min:0',
        ]);

        $transaction = DB::transaction(function () use ($data) {
            $items = [];
            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $product = Product::whereKey($item['id'])->lockForUpdate()->firstOrFail();
                $quantity = $item['quantity'];

                if ($product->stock < $quantity) {
                    throw new \RuntimeException("Stok {$product->name} tidak mencukupi.");
                }

                $lineTotal = $product->price * $quantity;
                $subtotal += $lineTotal;

                $items[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineTotal,
                ];

                $product->decrement('stock', $quantity);
            }

            if ($data['paid'] < $subtotal) {
                throw new \RuntimeException('Uang pembayaran kurang.');
            }

            return Transaction::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'items' => $items,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'paid' => $data['paid'],
                'change' => $data['paid'] - $subtotal,
            ]);
        });

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'invoice' => $transaction->invoice_number,
            'total' => $transaction->total,
            'change' => $transaction->change,
        ]);
    }
}
