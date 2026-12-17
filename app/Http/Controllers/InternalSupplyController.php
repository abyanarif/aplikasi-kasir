<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InternalSupplyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InternalSupplyController extends Controller
{
    /**
     * Display a listing of the internal supply logs and the log form.
     */
    public function index()
    {
        // Load only products designated as internal supply raw materials
        $products = Product::where('is_internal_supply', true)
            ->orderBy('name')
            ->get();

        // Load usage log history with associated products and users
        $logs = InternalSupplyLog::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.internal_supply.index', compact('products', 'logs'));
    }

    /**
     * Log usage of internal supplies (decrements stock and records transaction).
     */
    public function logUsage(Request $request)
    {
        $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
                function ($attribute, $value, $fail) {
                    $product = Product::find($value);
                    if ($product && !$product->is_internal_supply) {
                        $fail('Produk terpilih bukan merupakan bahan baku internal.');
                    }
                },
            ],
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // Lock the product row for update to ensure transaction safety / stock consistency
                $product = Product::lockForUpdate()->findOrFail($request->product_id);

                if ($product->stock < $request->quantity) {
                    throw new \Exception("Stok tidak mencukupi untuk bahan baku '{$product->name}' (Tersedia: {$product->stock}, Diminta: {$request->quantity}).");
                }

                // Decrement stock
                $product->decrement('stock', $request->quantity);

                // Create the internal supply log entry
                InternalSupplyLog::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'quantity' => $request->quantity,
                    'notes' => $request->notes,
                ]);
            });

            return redirect()->back()->with('success', 'Penggunaan bahan baku berhasil dicatat!');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
