<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\RefundLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        // Cashier or Admin can view transaction logs
        $transactions = Transaction::with('user', 'details.product')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        $refundLogs = RefundLog::with('transaction', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(15, ['*'], 'refund_page');

        return view('admin.transactions', compact('transactions', 'refundLogs'));
    }

    public function refund(Request $request, Transaction $transaction)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        if ($transaction->status === 'refunded') {
            return redirect()->back()->with('error', 'Transaksi ini sudah direfund sebelumnya.');
        }

        try {
            DB::transaction(function () use ($transaction, $request) {
                // Update transaction status
                $transaction->update([
                    'status' => 'refunded'
                ]);

                // Create refund log entry
                RefundLog::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => Auth::id(),
                    'reason' => $request->reason,
                    'total_refunded_amount' => $transaction->total_amount,
                ]);

                // Note: As per request, we DO NOT restore/increment product stock back here
            });

            return redirect()->back()->with('success', 'Transaksi berhasil direfund! Log finansial telah disesuaikan.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses refund: ' . $e->getMessage());
        }
    }
}
