<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\ShiftReport;

class ShiftClosing extends Component
{
    public $actual_cash = '';
    public $notes = '';

    public function mount()
    {
        if (auth()->user()->role === 'owner') {
            return redirect('/report');
        }
    }

    public function getExpectedCashProperty()
    {
        // Hitung semua transaksi cash hari ini
        return Transaction::whereDate('created_at', today())
            ->where('payment_method', 'cash')
            ->sum('total_amount');
    }

    public function getDifferenceProperty()
    {
        $actual = floatval($this->actual_cash);
        return $actual - $this->expected_cash;
    }

    public function submit()
    {
        $this->validate([
            'actual_cash' => 'required|numeric|min:0',
        ]);

        ShiftReport::create([
            'report_date' => today(),
            'cashier_name' => auth()->user()->name,
            'expected_cash' => $this->expected_cash,
            'actual_cash' => $this->actual_cash,
            'difference' => $this->difference,
            'notes' => $this->notes,
        ]);

        session()->flash('success', 'Tutup shift berhasil disimpan! Silakan logout atau serahkan kasir ke shift berikutnya.');
        
        $this->reset(['actual_cash', 'notes']);
    }

    public function render()
    {
        $todayReports = ShiftReport::whereDate('report_date', today())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.shift-closing', [
            'todayReports' => $todayReports
        ]);
    }
}
