<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CashShift;
use App\Models\CashierLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class CashierManagementController extends Controller
{
    public function index(Request $request)
    {
        // CRUD: Fetch cashiers
        $cashiers = User::where('role', 'cashier')
            ->orderBy('name')
            ->paginate(10, ['*'], 'cashier_page');

        // All cashiers for dropdown filter list
        $allCashiers = User::where('role', 'cashier')
            ->orderBy('name')
            ->get();

        // Active shifts (open status)
        $activeShifts = CashShift::with('user')
            ->where('status', 'open')
            ->orderBy('opened_at', 'desc')
            ->get();

        // Build query for closed shifts history log
        $shiftHistoryQuery = CashShift::with('user')
            ->where('status', 'close');

        // Build query for cashier logs audit trail
        $auditLogsQuery = CashierLog::with('user');

        // Apply filters
        if ($request->filled('user_id')) {
            $shiftHistoryQuery->where('user_id', $request->user_id);
            $auditLogsQuery->where('user_id', $request->user_id);
        }

        if ($request->filled('start_date')) {
            $shiftHistoryQuery->whereDate('opened_at', '>=', $request->start_date);
            $auditLogsQuery->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $shiftHistoryQuery->whereDate('opened_at', '<=', $request->end_date);
            $auditLogsQuery->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('filter_discrepancy') && $request->filter_discrepancy === 'only_tekor') {
            $shiftHistoryQuery->where('discrepancy', '!=', 0);
        }

        // Shift history logs (expected vs actual with discrepancies)
        $shiftHistory = $shiftHistoryQuery->orderBy('closed_at', 'desc')
            ->paginate(15, ['*'], 'history_page');

        // Audit trail from cashier_logs (use pagination to preserve RAM)
        $auditLogs = $auditLogsQuery->orderBy('created_at', 'desc')
            ->paginate(15, ['*'], 'audit_page');

        return view('admin.cashiers.index', compact('cashiers', 'allCashiers', 'activeShifts', 'shiftHistory', 'auditLogs'));
    }

    /**
     * Store a newly created cashier.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'cashier',
        ]);

        return redirect()->route('admin.cashiers.index')->with('success', 'Kasir baru berhasil ditambahkan!');
    }

    /**
     * Update the specified cashier.
     */
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'cashier') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('admin.cashiers.index')->with('success', 'Data kasir berhasil diperbarui!');
    }

    /**
     * Delete the specified cashier.
     */
    public function destroy(User $user)
    {
        if ($user->role !== 'cashier') {
            abort(403, 'Akses ditolak.');
        }

        // Check if cashier has transaction history or shift history
        $hasShifts = CashShift::where('user_id', $user->id)->exists();
        $hasTransactions = \App\Models\Transaction::where('user_id', $user->id)->exists();

        if ($hasShifts || $hasTransactions) {
            return redirect()->route('admin.cashiers.index')
                ->with('error', 'Gagal menghapus kasir: Kasir ini sudah memiliki riwayat shift atau transaksi di sistem.');
        }

        $user->delete();

        return redirect()->route('admin.cashiers.index')->with('success', 'Kasir berhasil dihapus!');
    }
}
