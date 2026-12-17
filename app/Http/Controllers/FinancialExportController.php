<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\RefundLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Rap2hpoutre\FastExcel\SheetCollection;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;

class FinancialExportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        // Default range to current month if not provided
        $startDateInput = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDateInput = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $startDate = Carbon::parse($startDateInput)->startOfDay();
        $endDate = Carbon::parse($endDateInput)->endOfDay();

        // 1. Prepare Styles
        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::DARK_BLUE); // Dark Navy background

        $integerStyle = (new Style())->setFormat('#,##0');
        $moneyStyle = (new Style())->setFormat('"Rp"#,##0');

        $columnStyles = [
            // Sheet 1 (Summary)
            'Jumlah' => $integerStyle,
            'Nilai Finansial (Rupiah)' => $moneyStyle,
            
            // Sheet 2 (Revenue)
            'Kuantitas' => $integerStyle,
            'Harga Jual Satuan' => $moneyStyle,
            'Harga Beli Satuan' => $moneyStyle,
            'Subtotal' => $moneyStyle,
            
            // Sheet 3 (Expenses)
            'Kuantitas Log' => $integerStyle,
            'Harga Beli Satuan Log' => $moneyStyle,
            'Total Biaya Operasional' => $moneyStyle,
        ];

        // Reference to capture the OpenSpout Writer instance dynamically
        $writerReference = null;

        // 2. Define Streaming Generators for the Sheets
        
        // Sheet 1: Summary metrics
        $summaryGenerator = function () use (&$writerReference, $startDate, $endDate) {
            if ($writerReference) {
                $sheet = $writerReference->getCurrentSheet();
                $sheet->setColumnWidth(35, 1);
                $sheet->setColumnWidth(18, 2);
                $sheet->setColumnWidth(25, 3);
                $sheet->setColumnWidth(40, 4);
            }

            // Calculations
            $transactionCount = Transaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'success')
                ->count();

            $revenue = Transaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'success')
                ->sum('total_amount');

            $cogs = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->whereBetween('transactions.created_at', [$startDate, $endDate])
                ->where('transactions.status', 'success')
                ->sum(DB::raw('transaction_details.quantity * transaction_details.buying_price'));

            $operationalExpenses = DB::table('internal_supply_logs')
                ->join('products', 'internal_supply_logs.product_id', '=', 'products.id')
                ->whereBetween('internal_supply_logs.created_at', [$startDate, $endDate])
                ->sum(DB::raw('internal_supply_logs.quantity * products.buying_price'));

            $netProfit = $revenue - $cogs - $operationalExpenses;

            $refundedCount = Transaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'refunded')
                ->count();

            $refundedAmount = RefundLog::whereBetween('created_at', [$startDate, $endDate])
                ->sum('total_refunded_amount');

            yield [
                'Metrik' => 'Periode Laporan',
                'Jumlah' => null,
                'Nilai Finansial (Rupiah)' => null,
                'Deskripsi' => "Dari {$startDate->format('Y-m-d')} s/d {$endDate->format('Y-m-d')}",
            ];
            yield [
                'Metrik' => 'Total Transaksi Sukses',
                'Jumlah' => $transactionCount,
                'Nilai Finansial (Rupiah)' => null,
                'Deskripsi' => 'Jumlah transaksi penjualan berstatus sukses',
            ];
            yield [
                'Metrik' => 'Total Omset (Revenue)',
                'Jumlah' => null,
                'Nilai Finansial (Rupiah)' => (int)$revenue,
                'Deskripsi' => 'Total penerimaan kotor dari penjualan',
            ];
            yield [
                'Metrik' => 'Total Harga Pokok Penjualan (HPP/COGS)',
                'Jumlah' => null,
                'Nilai Finansial (Rupiah)' => (int)$cogs,
                'Deskripsi' => 'Biaya modal produk yang terjual',
            ];
            yield [
                'Metrik' => 'Total Biaya Operasional (Bahan Baku)',
                'Jumlah' => null,
                'Nilai Finansial (Rupiah)' => (int)$operationalExpenses,
                'Deskripsi' => 'Total biaya penggunaan bahan baku internal',
            ];
            yield [
                'Metrik' => 'Keuntungan Bersih (Net Profit)',
                'Jumlah' => null,
                'Nilai Finansial (Rupiah)' => (int)$netProfit,
                'Deskripsi' => 'Omset - HPP - Biaya Operasional',
            ];
            yield [
                'Metrik' => 'Jumlah Transaksi Refund',
                'Jumlah' => $refundedCount,
                'Nilai Finansial (Rupiah)' => null,
                'Deskripsi' => 'Jumlah transaksi yang dibatalkan/refund',
            ];
            yield [
                'Metrik' => 'Total Nilai Refund',
                'Jumlah' => null,
                'Nilai Finansial (Rupiah)' => (int)$refundedAmount,
                'Deskripsi' => 'Total dana yang dikembalikan ke pelanggan',
            ];
        };

        // Sheet 2: Jurnal Pemasukan (All sales lines)
        $revenueGenerator = function () use (&$writerReference, $startDate, $endDate) {
            if ($writerReference) {
                $sheet = $writerReference->getCurrentSheet();
                $sheet->setColumnWidth(25, 1);
                $sheet->setColumnWidth(20, 2);
                $sheet->setColumnWidth(30, 3);
                $sheet->setColumnWidth(20, 4);
                $sheet->setColumnWidth(12, 5);
                $sheet->setColumnWidth(18, 6);
                $sheet->setColumnWidth(18, 7);
                $sheet->setColumnWidth(18, 8);
            }

            // Using lazy loading to stream DB lines row-by-row
            $detailsQuery = DB::table('transaction_details')
                ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->join('products', 'transaction_details.product_id', '=', 'products.id')
                ->where('transactions.status', 'success')
                ->whereBetween('transactions.created_at', [$startDate, $endDate])
                ->select([
                    'transactions.invoice_number as nomor_invoice',
                    'transactions.created_at as tanggal',
                    'products.name as nama_produk',
                    'products.barcode as barcode',
                    'transaction_details.quantity as kuantitas',
                    'transaction_details.selling_price as harga_jual_satuan',
                    'transaction_details.buying_price as harga_beli_satuan',
                    'transaction_details.subtotal as subtotal'
                ])
                ->orderBy('transactions.created_at', 'asc');

            foreach ($detailsQuery->lazy() as $row) {
                yield [
                    'Nomor Invoice' => $row->nomor_invoice,
                    'Tanggal' => $row->tanggal,
                    'Nama Produk' => $row->nama_produk,
                    'Barcode' => $row->barcode ?? '-',
                    'Kuantitas' => (int)$row->kuantitas,
                    'Harga Jual Satuan' => (int)$row->harga_jual_satuan,
                    'Harga Beli Satuan' => (int)$row->harga_beli_satuan,
                    'Subtotal' => (int)$row->subtotal,
                ];
            }
        };

        // Sheet 3: Biaya Operasional (Internal supply logs)
        $expensesGenerator = function () use (&$writerReference, $startDate, $endDate) {
            if ($writerReference) {
                $sheet = $writerReference->getCurrentSheet();
                $sheet->setColumnWidth(20, 1);
                $sheet->setColumnWidth(30, 2);
                $sheet->setColumnWidth(15, 3);
                $sheet->setColumnWidth(20, 4);
                $sheet->setColumnWidth(22, 5);
                $sheet->setColumnWidth(20, 6);
                $sheet->setColumnWidth(30, 7);
            }

            // Using lazy loading to stream DB lines row-by-row
            $expensesQuery = DB::table('internal_supply_logs')
                ->join('products', 'internal_supply_logs.product_id', '=', 'products.id')
                ->join('users', 'internal_supply_logs.user_id', '=', 'users.id')
                ->whereBetween('internal_supply_logs.created_at', [$startDate, $endDate])
                ->select([
                    'internal_supply_logs.created_at as tanggal',
                    'products.name as nama_produk',
                    'internal_supply_logs.quantity as kuantitas',
                    'products.buying_price as harga_beli_satuan',
                    'users.name as nama_user',
                    'internal_supply_logs.notes as catatan'
                ])
                ->orderBy('internal_supply_logs.created_at', 'asc');

            foreach ($expensesQuery->lazy() as $row) {
                $qty = (int)$row->kuantitas;
                $price = (int)$row->harga_beli_satuan;
                $totalCost = $qty * $price;

                yield [
                    'Tanggal' => $row->tanggal,
                    'Nama Produk' => $row->nama_produk,
                    'Kuantitas Log' => $qty,
                    'Harga Beli Satuan Log' => $price,
                    'Total Biaya Operasional' => $totalCost,
                    'Nama Pengguna' => $row->nama_user,
                    'Catatan' => $row->catatan ?? '-',
                ];
            }
        };

        // 3. Package all sheets in a SheetCollection
        $sheets = new SheetCollection([
            'Ringkasan Laporan' => $summaryGenerator(),
            'Jurnal Pemasukan' => $revenueGenerator(),
            'Biaya Operasional' => $expensesGenerator()
        ]);

        $fileName = 'Laporan-Keuangan-' . $startDate->format('Ymd') . '-to-' . $endDate->format('Ymd') . '.xlsx';

        // 4. Instantiate FastExcel, configure, and stream the download
        $fastExcel = new FastExcel($sheets);
        
        // Inject styles
        $fastExcel->headerStyle($headerStyle);
        $fastExcel->setColumnStyles($columnStyles);

        // Intercept writer creation to get active writer reference for column width configuration
        $fastExcel->configureWriterUsing(function ($options, $extension) use (&$writerReference) {
            $writerReference = new \OpenSpout\Writer\XLSX\Writer($options);
            return $writerReference;
        });

        return $fastExcel->download($fileName);
    }
}
