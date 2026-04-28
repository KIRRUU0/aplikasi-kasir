<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Exception;

class TransactionService
{
    /**
     * Store a new transaction
     *
     * @param array $data
     * @return Transaction
     * @throws Exception
     */
    public function store(array $data)
    {
        DB::beginTransaction();

        try {
            // Calculate subtotal amount
            $subtotalAmount = 0;
            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                
                if (!$product) {
                    throw new Exception("Product with ID {$item['product_id']} not found.");
                }

                if ($product->stock < $item['quantity']) {
                    throw new Exception("Insufficient stock for product: {$product->name}. Current stock: {$product->stock}");
                }

                $subtotalAmount += $product->sell_price * $item['quantity'];
            }

            $discountAmount = $data['discount_amount'] ?? 0;
            $taxAmount = $data['tax_amount'] ?? 0;
            $totalAmount = $subtotalAmount - $discountAmount + $taxAmount;

            // Create Transaction
            $transaction = Transaction::create([
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'customer_name' => $data['customer_name'] ?? null,
                'order_type' => $data['order_type'] ?? 'dine-in',
                'table_number' => $data['table_number'] ?? null,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => $data['paid_amount'],
                'change_amount' => max(0, $data['paid_amount'] - $totalAmount),
                'payment_method' => $data['payment_method'] ?? 'cash',
                'user_id' => $data['user_id'] ?? null,
            ]);

            // Process Details & Stock
            foreach ($data['items'] as $item) {
                $product = Product::find($item['product_id']);
                $subtotal = $product->sell_price * $item['quantity'];

                $transaction->details()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price_at_transaction' => $product->sell_price,
                    'subtotal' => $subtotal,
                    'notes' => $item['note'] ?? null,
                ]);

                // Deduct stock
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return $transaction;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
