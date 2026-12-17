<?php

namespace App\Http\Controllers;

use App\Models\CashShift;
use App\Models\CashierLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CashShiftController extends Controller
{
    /**
     * Show the shift opening form.
     */
    public function showOpenShiftForm()
    {
        $hasOpenShift = CashShift::where('user_id', Auth::id())
            ->where('status', 'open')
            ->exists();

        if ($hasOpenShift) {
            return redirect()->route('cashier.pos');
        }

        return view('pos.shift_setup');
    }

    /**
     * Open a new shift.
     */
    public function openShift(Request $request)
    {
        $request->validate([
            'opening_cash' => 'required|integer|min:0',
        ]);

        $exists = CashShift::where('user_id', Auth::id())
            ->where('status', 'open')
            ->exists();

        if ($exists) {
            return redirect()->route('cashier.pos')->with('error', 'Anda sudah memiliki shift yang sedang berjalan.');
        }

        CashShift::create([
            'user_id' => Auth::id(),
            'opened_at' => Carbon::now(),
            'opening_cash' => $request->opening_cash,
            'system_expected_cash' => $request->opening_cash, // Base expected cash is the float
            'status' => 'open'
        ]);

        CashierLog::create([
            'user_id' => Auth::id(),
            'action_type' => 'SHIFT_OPEN',
            'description' => "Shift dibuka dengan modal awal Rp " . number_format($request->opening_cash, 0, ',', '.')
        ]);

        return redirect()->route('cashier.pos')->with('success', 'Shift kasir berhasil dibuka!');
    }

    /**
     * Close the active shift.
     */
    public function closeShift(Request $request)
    {
        // Accept either actual_physical_cash or actual_closing_cash for backward compatibility
        $inputName = $request->has('actual_physical_cash') ? 'actual_physical_cash' : 'actual_closing_cash';

        $request->validate([
            $inputName => 'required|integer|min:0',
            'note' => 'nullable|string|max:1000'
        ]);

        $shift = CashShift::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();

        if (!$shift) {
            return redirect()->route('login')->with('error', 'Tidak ada shift aktif yang ditemukan.');
        }

        $actual = (int) $request->input($inputName);

        // Query total transactions within opened_at and current time
        $totalSales = Transaction::where('user_id', Auth::id())
            ->where('status', 'success')
            ->whereBetween('created_at', [$shift->opened_at, Carbon::now()])
            ->sum('total_amount');

        $expected = (int) $shift->opening_cash + (int) $totalSales;
        $discrepancy = $actual - $expected;

        $shift->update([
            'closed_at' => Carbon::now(),
            'system_expected_cash' => $expected,
            'actual_physical_cash' => $actual,
            'discrepancy' => $discrepancy,
            'status' => 'close',
            'notes' => $request->note
        ]);

        CashierLog::create([
            'user_id' => Auth::id(),
            'action_type' => 'SHIFT_CLOSE',
            'description' => "Shift ditutup. Fisik: Rp " . number_format($actual, 0, ',', '.') . ", Ekspektasi: Rp " . number_format($expected, 0, ',', '.') . ", Selisih: Rp " . number_format($discrepancy, 0, ',', '.') . ($request->note ? " | Catatan: " . $request->note : "")
        ]);

        // Clear session and log out
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $diffText = $discrepancy >= 0 ? 'Surplus: Rp ' . number_format($discrepancy, 0, ',', '.') : 'Defisit: Rp ' . number_format(abs($discrepancy), 0, ',', '.');
        return redirect()->route('login')->with('success', "Shift kasir ditutup dengan sukses. Selisih laci: Rp " . number_format($discrepancy, 0, ',', '.') . " ({$diffText})");
    }
}
