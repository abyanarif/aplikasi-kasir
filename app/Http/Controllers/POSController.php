<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class POSController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        // Load products along with category
        $products = Product::with('category', 'bundleItems.childProduct')->get();
        
        return view('pos.checkout', compact('categories', 'products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'cart.*.selling_price' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        // Enforce active cash shift validation
        $activeShift = \App\Models\CashShift::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();

        if (!$activeShift) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus membuka Shift Kasir terlebih dahulu sebelum melayani transaksi!'
            ], 422);
        }

        $cart = $request->input('cart');
        $paidAmount = (float) $request->input('paid_amount');

        try {
            $response = DB::transaction(function () use ($cart, $paidAmount, $activeShift) {
                $totalAmount = 0.0;
                $detailsData = [];
                
                // Validate stock and calculate total first
                foreach ($cart as $cartItem) {
                    $product = Product::findOrFail($cartItem['id']);
                    $qty = (int) $cartItem['quantity'];
                    $clientPrice = (float) $cartItem['selling_price'];

                    // Price Lock validation: Ensure prices haven't been tampered with or changed in DB
                    if (abs((float)$product->selling_price - $clientPrice) > 0.01) {
                        throw new \Exception("Harga produk '{$product->name}' telah berubah di sistem. Silakan update halaman kasir.");
                    }

                    $subtotal = $product->selling_price * $qty;
                    $totalAmount += $subtotal;

                    $detailsData[] = [
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'barcode' => $product->barcode,
                        'quantity' => $qty,
                        'buying_price' => $product->buying_price,
                        'selling_price' => $product->selling_price,
                        'subtotal' => $subtotal,
                        'is_service' => $product->is_service,
                    ];
                }

                if ($paidAmount < $totalAmount) {
                    throw new \Exception("Uang bayar tidak mencukupi (Total: Rp " . number_format($totalAmount, 0, ',', '.') . ")");
                }

                $changeAmount = $paidAmount - $totalAmount;

                // Generate a highly collision-resistant invoice number using the current date, exact timestamp microtime, and a short 4-digit cryptographically secure random integer fallback
                $microtime = explode(' ', microtime());
                $timestamp = date('YmdHis', $microtime[1]);
                $microseconds = sprintf('%06d', round($microtime[0] * 1000000));
                $invoiceNumber = 'INV-' . $timestamp . '-' . $microseconds . '-' . str_pad(random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

                // Create Transaction
                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => Auth::id(),
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'status' => 'success',
                ]);

                // Create Details and Decrement Stocks
                foreach ($detailsData as $detail) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $detail['product_id'],
                        'quantity' => $detail['quantity'],
                        'buying_price' => $detail['buying_price'],
                        'selling_price' => $detail['selling_price'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    // Decrement stock using database-level atomic conditional statement
                    $updated = DB::table('products')
                        ->where('id', $detail['product_id'])
                        ->where('is_service', false) // Only restrict physical products
                        ->where('stock', '>=', $detail['quantity'])
                        ->decrement('stock', $detail['quantity']);

                    if (!$updated && !$detail['is_service']) {
                        throw new \Exception("Gagal memproses transaksi. Stok produk telah berubah atau tidak mencukupi di laci database. Silakan periksa kembali.");
                    }
                }

                // Increment active shift's expected closing cash
                $activeShift->increment('system_expected_cash', $totalAmount);

                return [
                    'success' => true,
                    'message' => 'Transaksi berhasil diproses!',
                    'invoice_number' => $transaction->invoice_number,
                    'total_amount' => $transaction->total_amount,
                    'paid_amount' => $transaction->paid_amount,
                    'change_amount' => $transaction->change_amount,
                    'cashier' => Auth::user()->name,
                    'date' => $transaction->created_at->format('Y-m-d H:i:s'),
                    'items' => $detailsData
                ];
            });

            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
