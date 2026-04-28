<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaction;

class BaristaDisplay extends Component
{
    public function mount()
    {
        // Allowed for everyone (owner & kasir)
    }

    public function markAsCompleted($transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->update(['status' => 'completed']);
            session()->flash('success', 'Pesanan ' . $transaction->invoice_number . ' selesai!');
        }
    }

    public function render()
    {
        // Hanya ambil transaksi hari ini yang statusnya pending
        $pendingOrders = Transaction::with('details.product')
            ->whereDate('created_at', today())
            ->where('status', 'pending')
            ->orderBy('id', 'asc')
            ->get();

        return view('livewire.barista-display', [
            'pendingOrders' => $pendingOrders
        ]);
    }
}
