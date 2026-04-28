<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Expense;

class ExpenseIndex extends Component
{
    use WithPagination;

    public $description;
    public $amount;
    public $expense_date;
    public $category = 'Operasional';

    protected $rules = [
        'description' => 'required|string|min:3',
        'amount' => 'required|numeric|min:0',
        'expense_date' => 'required|date',
        'category' => 'required|string',
    ];

    public function mount()
    {
        if (auth()->user()->role !== 'owner') {
            return redirect('/kasir');
        }
        $this->expense_date = date('Y-m-d');
    }

    public function save()
    {
        $this->validate();

        Expense::create([
            'description' => $this->description,
            'amount' => $this->amount,
            'expense_date' => $this->expense_date,
            'category' => $this->category,
        ]);

        $this->reset(['description', 'amount']);
        $this->expense_date = date('Y-m-d');
        
        session()->flash('success', 'Pengeluaran berhasil dicatat!');
    }

    public function delete($id)
    {
        Expense::destroy($id);
        session()->flash('success', 'Catatan pengeluaran dihapus.');
    }

    public function render()
    {
        return view('livewire.expense-index', [
            'expenses' => Expense::orderBy('expense_date', 'desc')->paginate(10)
        ]);
    }
}
