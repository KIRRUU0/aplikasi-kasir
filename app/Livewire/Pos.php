<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Services\TransactionService;

class Pos extends Component
{
    public $search = '';
    public $cart = [];
    public $paid_amount = '';
    public $payment_method = 'cash';
    public $category_id = null;
    public $showQRIS = false;
    public $customer_name = '';

    public $order_type = 'dine-in';
    public $table_number = '';
    public $discount_percent = 0;
    public $apply_tax = false;

    public function mount()
    {
        if (auth()->user()->role === 'owner') {
            return redirect('/report');
        }
    }

    public function setCategory($id)
    {
        $this->category_id = $id;
    }

    public function clearCart()
    {
        $this->cart = [];
        $this->paid_amount = '';
        $this->customer_name = '';
        $this->order_type = 'dine-in';
        $this->table_number = '';
        $this->discount_percent = 0;
        $this->apply_tax = false;
        session()->flash('success', 'Pesanan berhasil dibatalkan.');
    }

    public function confirmQRISPayment()
    {
        $this->paid_amount = $this->getGrandTotalProperty();
        $this->checkout(app(TransactionService::class));
        $this->showQRIS = false;
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);
        if (!$product) return;

        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['quantity'] < $product->stock) {
                $this->cart[$productId]['quantity']++;
            } else {
                session()->flash('error', 'Stok tidak cukup untuk ' . $product->name);
            }
        } else {
            if ($product->stock > 0) {
                $this->cart[$productId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->sell_price,
                    'quantity' => 1,
                    'stock' => $product->stock,
                    'note' => '',
                ];
            } else {
                session()->flash('error', 'Stok habis untuk ' . $product->name);
            }
        }
    }

    public function updateNote($productId, $note)
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['note'] = $note;
        }
    }

    public function updateQuantity($productId, $action)
    {
        if (!isset($this->cart[$productId])) return;

        if ($action === 'increase') {
            if ($this->cart[$productId]['quantity'] < $this->cart[$productId]['stock']) {
                $this->cart[$productId]['quantity']++;
            }
        } elseif ($action === 'decrease') {
            if ($this->cart[$productId]['quantity'] > 1) {
                $this->cart[$productId]['quantity']--;
            } else {
                unset($this->cart[$productId]);
            }
        }
    }

    public function removeFromCart($productId)
    {
        unset($this->cart[$productId]);
    }

    public function getSubtotalProperty()
    {
        return collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    public function getDiscountAmountProperty()
    {
        $subtotal = $this->getSubtotalProperty();
        $percent = is_numeric($this->discount_percent) ? min(100, max(0, $this->discount_percent)) : 0;
        return $subtotal * ($percent / 100);
    }

    public function getTaxAmountProperty()
    {
        if (!$this->apply_tax) return 0;
        $subtotalAfterDiscount = $this->getSubtotalProperty() - $this->getDiscountAmountProperty();
        return $subtotalAfterDiscount * 0.11; // 11% PPN
    }

    public function getGrandTotalProperty()
    {
        $subtotal = $this->getSubtotalProperty();
        $discount = $this->getDiscountAmountProperty();
        $tax = $this->getTaxAmountProperty();
        return $subtotal - $discount + $tax;
    }

    public function checkout(TransactionService $transactionService)
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang kosong!');
            return;
        }

        if ($this->order_type === 'dine-in' && empty($this->table_number)) {
            session()->flash('error', 'Nomor meja wajib diisi untuk Dine In!');
            return;
        }

        $grandTotal = $this->getGrandTotalProperty();

        if ($this->payment_method === 'qris' && !$this->showQRIS) {
            $this->showQRIS = true;
            return;
        }

        $paid = (float) $this->paid_amount;

        if ($paid < $grandTotal) {
            session()->flash('error', 'Uang pembayaran kurang!');
            return;
        }

        $items = collect($this->cart)->map(function ($item) {
            return [
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'note' => $item['note'] ?? null,
            ];
        })->values()->toArray();

        try {
            $transaction = $transactionService->store([
                'paid_amount' => $paid,
                'items' => $items,
                'payment_method' => $this->payment_method,
                'customer_name' => $this->customer_name,
                'order_type' => $this->order_type,
                'table_number' => $this->order_type === 'dine-in' ? $this->table_number : null,
                'tax_amount' => $this->getTaxAmountProperty(),
                'discount_amount' => $this->getDiscountAmountProperty(),
                'user_id' => null,
            ]);

            $this->clearCart();
            
            session()->flash('success', 'Transaksi berhasil!');
            
            // Dispatch event to open print receipt
            $this->dispatch('print-receipt', transactionId: $transaction->id);

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $query = Product::query()
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('sku', 'like', '%' . $this->search . '%');
            });

        if ($this->category_id) {
            $query->where('category_id', $this->category_id);
        }

        $products = $query->orderBy('id', 'desc')->get();
        $categories = \App\Models\Category::all();

        return view('livewire.pos', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}
