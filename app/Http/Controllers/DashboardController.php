<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\RefundLog;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Calculate Profits based on (selling_price - buying_price) * quantity
        // Exclude refunded transactions
        
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Today's stats
        $todayStats = $this->getStatsForPeriod($today, Carbon::now()->endOfDay());
        
        // This Week's stats
        $weekStats = $this->getStatsForPeriod($startOfWeek, Carbon::now()->endOfDay());
        
        // This Month's stats
        $monthStats = $this->getStatsForPeriod($startOfMonth, Carbon::now()->endOfDay());

        // Low stock count
        $lowStockCount = Product::whereColumn('stock', '<', 'min_stock_threshold')->count();

        // Recent transactions
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'todayStats', 
            'weekStats', 
            'monthStats', 
            'lowStockCount', 
            'recentTransactions'
        ));
    }

    public function profitReport(Request $request)
    {
        $startDateInput = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDateInput = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $startDate = Carbon::parse($startDateInput)->startOfDay();
        $endDate = Carbon::parse($endDateInput)->endOfDay();

        $stats = $this->getStatsForPeriod($startDate, $endDate);

        // Fetch transactions for listing in the report
        $transactions = Transaction::with('user', 'details.product')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reports', compact('stats', 'startDateInput', 'endDateInput', 'transactions'));
    }

    private function getStatsForPeriod($start, $end)
    {
        // Total transactions count
        $transactionCount = Transaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'success')
            ->count();

        // Revenue (sum of total_amount)
        $revenue = Transaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'success')
            ->sum('total_amount');

        // Total COGS: sum(transaction_details.quantity * transaction_details.buying_price)
        $cogs = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$start, $end])
            ->where('transactions.status', 'success')
            ->sum(DB::raw('transaction_details.quantity * transaction_details.buying_price'));

        // Total Store Operational Expenses: sum(internal_supply_logs.quantity * products.buying_price)
        $operationalExpenses = DB::table('internal_supply_logs')
            ->join('products', 'internal_supply_logs.product_id', '=', 'products.id')
            ->whereBetween('internal_supply_logs.created_at', [$start, $end])
            ->sum(DB::raw('internal_supply_logs.quantity * products.buying_price'));

        // Net Profit
        $netProfit = $revenue - $cogs - $operationalExpenses;

        // Refund stats in period
        $refundedCount = Transaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'refunded')
            ->count();

        $refundedAmount = RefundLog::whereBetween('created_at', [$start, $end])
            ->sum('total_refunded_amount');

        return [
            'transactions_count' => $transactionCount,
            'revenue' => (float)$revenue,
            'cogs' => (float)$cogs,
            'operational_expenses' => (float)$operationalExpenses,
            'net_profit' => (float)$netProfit,
            'refunded_count' => $refundedCount,
            'refunded_amount' => (float)$refundedAmount,
        ];
    }
}
