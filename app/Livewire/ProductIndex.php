<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductImport;
use Illuminate\Support\Facades\Storage;

class ProductIndex extends Component
{
    use WithFileUploads, WithPagination;

    public $file;
    public $search = '';
    public $newCategoryName = '';
    
    // Form Properties
    public $isModalOpen = false;
    public $productId = null;
    public $sku, $name, $buy_price, $sell_price, $stock, $category_id;
    public $product_image;
    public $old_image;

    public function mount()
    {
        if (auth()->user()->role !== 'owner') {
            return redirect('/kasir');
        }
        $this->generateSKU();
    }

    public function generateSKU()
    {
        $this->sku = 'POS-' . strtoupper(substr(uniqid(), -5));
    }

    public function create()
    {
        $this->resetInputFields();
        $this->generateSKU();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->productId = $id;
        $this->sku = $product->sku;
        $this->name = $product->name;
        $this->buy_price = $product->buy_price;
        $this->sell_price = $product->sell_price;
        $this->stock = $product->stock;
        $this->category_id = $product->category_id;
        $this->old_image = $product->image;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'sku' => 'required|unique:products,sku,' . $this->productId,
            'name' => 'required|string|max:255',
            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'product_image' => 'nullable|image|max:2048', // 2MB Max
        ]);

        $imagePath = $this->old_image;

        if ($this->product_image) {
            $path = $this->product_image->store('products', 'public');
            $imagePath = '/storage/' . $path;
        }

        Product::updateOrCreate(['id' => $this->productId], [
            'sku' => $this->sku,
            'name' => $this->name,
            'buy_price' => $this->buy_price,
            'sell_price' => $this->sell_price,
            'stock' => $this->stock,
            'category_id' => $this->category_id,
            'image' => $imagePath,
        ]);

        session()->flash('success', $this->productId ? 'Produk berhasil diupdate!' : 'Produk baru berhasil ditambahkan!');
        
        $this->closeModal();
    }

    public function delete($id)
    {
        Product::findOrFail($id)->delete();
        session()->flash('success', 'Produk berhasil dihapus!');
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->productId = null;
        $this->name = '';
        $this->buy_price = '';
        $this->sell_price = '';
        $this->stock = '';
        $this->category_id = '';
        $this->product_image = null;
        $this->old_image = null;
    }

    public function saveCategory()
    {
        $this->validate([
            'newCategoryName' => 'required|string|min:3|unique:categories,name',
        ]);

        Category::create([
            'name' => $this->newCategoryName
        ]);

        $this->newCategoryName = '';
        session()->flash('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function import()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new ProductImport, $this->file->getRealPath());
            session()->flash('success', 'Produk berhasil diimpor!');
            $this->reset('file');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal mengimpor: ' . $e->getMessage());
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $products = Product::with('category')
            ->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('sku', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        $categories = Category::all();

        return view('livewire.product-index', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}
