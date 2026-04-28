<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductImport implements ToCollection, WithHeadingRow, WithValidation
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $product = Product::where('sku', $row['sku'])->first();

            if ($product) {
                // Upsert stok (menambahkan stok)
                $product->update([
                    'stock' => $product->stock + $row['stock'],
                    'buy_price' => $row['buy_price'] ?? $product->buy_price,
                    'sell_price' => $row['sell_price'] ?? $product->sell_price,
                    'name' => $row['name'] ?? $product->name,
                ]);
            } else {
                // Handle Category (Find or Create by name if provided)
                $categoryId = null;
                if (!empty($row['category'])) {
                    $category = \App\Models\Category::firstOrCreate(['name' => $row['category']]);
                    $categoryId = $category->id;
                }

                Product::create([
                    'sku' => $row['sku'],
                    'name' => $row['name'],
                    'stock' => $row['stock'],
                    'buy_price' => $row['buy_price'],
                    'sell_price' => $row['sell_price'],
                    'category_id' => $categoryId,
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'sku' => 'required|string',
            'buy_price' => 'required|numeric',
            'sell_price' => 'required|numeric',
            'stock' => 'required|integer',
        ];
    }
}
