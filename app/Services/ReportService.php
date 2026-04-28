<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Get Profit and Loss Report
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getProfitLossReport($startDate = null, $endDate = null)
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now()->startOfMonth();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now()->endOfMonth();

        // 1. Total Penjualan
        $totalSales = Transaction::whereBetween('created_at', [$start, $end])
            ->sum('total_amount');

        // 2. Harga Modal Barang Terjual (COGS)
        // Join transaction_details with products to get buy_price
        $cogs = TransactionDetail::join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('products', 'products.id', '=', 'transaction_details.product_id')
            ->whereBetween('transactions.created_at', [$start, $end])
            ->sum(DB::raw('transaction_details.quantity * products.buy_price'));

        // 3. Total Pengeluaran
        $totalExpenses = Expense::whereBetween('expense_date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->sum('amount');

        // Net Profit
        $netProfit = $totalSales - $cogs - $totalExpenses;

        return [
            'period' => [
                'start' => $start->format('Y-m-d'),
                'end' => $end->format('Y-m-d'),
            ],
            'revenue' => [
                'total_sales' => (float) $totalSales,
            ],
            'costs' => [
                'cogs' => (float) $cogs,
                'expenses' => (float) $totalExpenses,
            ],
            'net_profit' => (float) $netProfit,
        ];
    }
}
