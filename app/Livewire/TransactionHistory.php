<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;

class TransactionHistory extends Component
{
    use WithPagination;

    public $search = '';
    public $date_filter = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Transaction::query()
            ->with('details.product')
            ->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('invoice_number', 'like', '%' . $this->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->date_filter) {
            $query->whereDate('created_at', $this->date_filter);
        }

        return view('livewire.transaction-history', [
            'transactions' => $query->paginate(10)
        ]);
    }
}
