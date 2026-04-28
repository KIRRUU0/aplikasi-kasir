<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start_date;
    protected $end_date;

    public function __construct($start_date, $end_date)
    {
        $this->start_date = Carbon::parse($start_date)->startOfDay();
        $this->end_date = Carbon::parse($end_date)->endOfDay();
    }

    public function collection()
    {
        return Transaction::whereBetween('created_at', [$this->start_date, $this->end_date])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Waktu Transaksi',
            'No Invoice',
            'Nama Pelanggan',
            'Tipe Pesanan',
            'No Meja',
            'Metode Pembayaran',
            'Diskon',
            'PPN',
            'Total Belanja'
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->created_at->format('d/m/Y H:i:s'),
            $transaction->invoice_number,
            $transaction->customer_name ?? '-',
            strtoupper($transaction->order_type ?? 'DINE-IN'),
            $transaction->table_number ?? '-',
            strtoupper($transaction->payment_method),
            $transaction->discount_amount,
            $transaction->tax_amount,
            $transaction->total_amount,
        ];
    }
}
