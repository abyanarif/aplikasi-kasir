<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        if ($product->isDirty('stock')) {
            $oldStock = (int) $product->getOriginal('stock');
            $newStock = (int) $product->stock;
            $diff = $newStock - $oldStock;

            // Deduce movement activity type
            $type = 'adjustment';
            $ref = 'Penyesuaian Manual (Dashboard)';

            if (request()->routeIs('cashier.checkout')) {
                $type = 'sale';
                $ref = 'Checkout Kasir (POS)';
            } elseif (request()->routeIs('transactions.refund')) {
                $type = 'refund';
                $ref = 'Refund Transaksi';
            } elseif (request()->routeIs('admin.internal-supply.log')) {
                $type = 'adjustment';
                $ref = 'Bahan Baku Internal';
            }

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => $type,
                'quantity' => $diff,
                'reference' => $ref,
                'notes' => "Stok diubah dari {$oldStock} menjadi {$newStock}",
            ]);
        }
    }
}
