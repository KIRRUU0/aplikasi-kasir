<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\ReportService;

class Report extends Component
{
    public $start_date;
    public $end_date;

    public function mount()
    {
        if (auth()->user()->role !== 'owner') {
            return redirect('/kasir');
        }
        $this->start_date = now()->startOfMonth()->format('Y-m-d');
        $this->end_date = now()->format('Y-m-d');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ReportExport($this->start_date, $this->end_date),
            'Laporan_Penjualan_' . $this->start_date . '_sd_' . $this->end_date . '.xlsx'
        );
    }

    public function render(ReportService $reportService)
    {
        $start = \Carbon\Carbon::parse($this->start_date)->startOfDay();
        $end = \Carbon\Carbon::parse($this->end_date)->endOfDay();

        $reportData = $reportService->getProfitLossReport($this->start_date, $this->end_date);
        
        // Statistik Hari Ini
        $todayStats = [
            'sales' => \App\Models\Transaction::whereDate('created_at', today())->sum('total_amount'),
            'orders' => \App\Models\Transaction::whereDate('created_at', today())->count(),
            'expenses' => \App\Models\Expense::whereDate('expense_date', today())->sum('amount'),
        ];

        // Produk Terlaris berdasarkan periode
        $topProducts = \App\Models\TransactionDetail::join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->whereBetween('transactions.created_at', [$start, $end])
            ->select('transaction_details.product_id', \DB::raw('SUM(transaction_details.quantity) as total_qty'))
            ->groupBy('transaction_details.product_id')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->with('product')
            ->get();

        // Transaksi Terbaru berdasarkan periode
        $recentTransactions = \App\Models\Transaction::whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $lowStockProducts = \App\Models\Product::where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->get();

        return view('livewire.report', [
            'reportData' => $reportData,
            'todayStats' => $todayStats,
            'topProducts' => $topProducts,
            'recentTransactions' => $recentTransactions,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
