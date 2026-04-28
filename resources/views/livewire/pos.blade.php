<div class="h-full flex flex-col md:flex-row gap-6">
    <!-- Left: Products -->
    <div class="flex-1 flex flex-col h-full bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama produk atau SKU..." class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition mb-4" />
            
            <!-- Category Filter -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-hide">
                <button wire:click="setCategory(null)" class="flex-shrink-0 px-4 py-2 rounded-full text-xs font-bold transition {{ is_null($category_id) ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                    SEMUA
                </button>
                @foreach($categories as $category)
                <button wire:click="setCategory({{ $category->id }})" class="flex-shrink-0 px-4 py-2 rounded-full text-xs font-bold transition {{ $category_id == $category->id ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                    {{ strtoupper($category->name) }}
                </button>
                @endforeach
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto p-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse($products as $product)
                <div wire:click="addToCart({{ $product->id }})" class="cursor-pointer group bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-md hover:border-indigo-300 transition flex flex-col">
                    <div class="h-32 w-full bg-gray-50 overflow-hidden">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-indigo-200">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 text-center">
                        <h3 class="font-medium text-gray-800 line-clamp-1 text-sm">{{ $product->name }}</h3>
                        <p class="text-[10px] text-gray-400 italic mb-1">{{ $product->category?->name ?? 'Tanpa Kategori' }}</p>
                        <p class="text-indigo-600 font-bold text-sm">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</p>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-10 text-center text-gray-400">
                    Tidak ada produk ditemukan.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right: Cart -->
    <div class="w-full md:w-96 flex flex-col bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden h-full">
        <div class="p-4 border-b border-gray-100 bg-indigo-50 flex flex-col gap-3">
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-indigo-900 text-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Keranjang
                </h2>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="p-1.5 bg-white border border-gray-200 text-gray-400 hover:text-red-500 hover:border-red-200 hover:bg-red-50 rounded-lg transition" title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="/transactions" class="flex-1 flex items-center justify-center gap-1.5 py-2 px-2 bg-white border border-indigo-100 text-indigo-600 rounded-lg text-[10px] font-bold hover:bg-indigo-50 hover:border-indigo-200 transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    HISTORI
                </a>
                <a href="/barista" target="_blank" class="flex-1 flex items-center justify-center gap-1.5 py-2 px-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-[10px] font-bold hover:bg-emerald-600 hover:text-white transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    DAPUR
                </a>
                @if(count($cart) > 0)
                <button wire:click="clearCart" wire:confirm="Yakin ingin membatalkan semua pesanan?" class="flex-1 flex items-center justify-center gap-1.5 py-2 px-2 bg-red-50 border border-red-100 text-red-600 rounded-lg text-[10px] font-bold hover:bg-red-600 hover:text-white transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    BATALKAN
                </button>
                @endif
            </div>
        </div>

        <div class="p-4 border-b border-gray-100 bg-white space-y-3">
            <div>
                <label class="block text-[10px] text-gray-500 uppercase font-bold mb-1">Nama Pembeli</label>
                <input type="text" wire:model="customer_name" class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm" placeholder="Contoh: Budi" />
            </div>
            
            <div class="grid grid-cols-2 gap-2">
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="order_type" value="dine-in" class="peer sr-only" />
                    <div class="text-center px-3 py-2 rounded-lg border border-gray-200 peer-checked:bg-indigo-50 peer-checked:border-indigo-500 peer-checked:text-indigo-700 text-sm font-medium transition hover:bg-gray-50">
                        Dine-in
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="order_type" value="takeaway" class="peer sr-only" />
                    <div class="text-center px-3 py-2 rounded-lg border border-gray-200 peer-checked:bg-indigo-50 peer-checked:border-indigo-500 peer-checked:text-indigo-700 text-sm font-medium transition hover:bg-gray-50">
                        Takeaway
                    </div>
                </label>
            </div>

            @if($order_type === 'dine-in')
            <div>
                <label class="block text-[10px] text-gray-500 uppercase font-bold mb-1">Nomor Meja</label>
                <input type="text" wire:model="table_number" class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm" placeholder="Contoh: 01" />
            </div>
            @endif
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            @if(session()->has('error'))
                <div class="p-3 bg-red-100 text-red-700 rounded-lg text-sm mb-4">
                    {{ session('error') }}
                </div>
            @endif
            @if(session()->has('success'))
                <div class="p-3 bg-green-100 text-green-700 rounded-lg text-sm mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($cart as $id => $item)
            <div class="border-b border-gray-50 pb-3 group">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex-1 pr-2">
                        <h4 class="font-medium text-sm text-gray-800 line-clamp-1">{{ $item['name'] }}</h4>
                        <p class="text-indigo-600 text-sm font-semibold">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button wire:click="updateQuantity({{ $id }}, 'decrease')" class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 text-gray-600">-</button>
                        <span class="w-6 text-center text-sm font-medium">{{ $item['quantity'] }}</span>
                        <button wire:click="updateQuantity({{ $id }}, 'increase')" class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 text-gray-600">+</button>
                        
                        <button wire:click="removeFromCart({{ $id }})" class="ml-2 p-1 text-red-300 hover:text-red-500 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    <input type="text" wire:model.live.debounce.500ms="cart.{{ $id }}.note" placeholder="Catatan opsional (Less sugar, no ice)..." class="w-full text-xs text-gray-600 border-none bg-gray-50 rounded px-2 py-1 focus:ring-1 focus:ring-indigo-300 outline-none">
                </div>
            </div>
            @empty
            <div class="h-full flex flex-col items-center justify-center text-gray-400">
                <svg class="w-16 h-16 mb-2 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <p>Keranjang kosong</p>
            </div>
            @endforelse
        </div>

        <div class="p-4 border-t border-gray-100 bg-gray-50">
            <!-- Tax & Discount Controls -->
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-bold mb-1">Diskon (%)</label>
                    <div class="relative">
                        <input type="number" wire:model.live="discount_percent" class="w-full px-3 py-2 pr-8 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm" placeholder="0" min="0" max="100" />
                        <span class="absolute right-3 top-2 text-gray-400 text-sm font-bold">%</span>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-bold mb-1">Pajak PPN</label>
                    <label class="flex items-center gap-2 mt-2 cursor-pointer">
                        <input type="checkbox" wire:model.live="apply_tax" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500 border-gray-300" />
                        <span class="text-sm font-medium text-gray-700">Terapkan 11%</span>
                    </label>
                </div>
            </div>

            <!-- Totals Breakdown -->
            <div class="space-y-1 mb-4 border-b border-gray-200 pb-3">
                <div class="flex justify-between items-center text-xs text-gray-500">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($this->discountAmount > 0)
                <div class="flex justify-between items-center text-xs text-red-500">
                    <span>Diskon ({{ $discount_percent }}%)</span>
                    <span>- Rp {{ number_format($this->discountAmount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($apply_tax)
                <div class="flex justify-between items-center text-xs text-emerald-600">
                    <span>PPN (11%)</span>
                    <span>+ Rp {{ number_format($this->taxAmount, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>

            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-800 font-bold">TOTAL</span>
                <span class="text-2xl font-black text-indigo-900">Rp {{ number_format($this->grandTotal, 0, ',', '.') }}</span>
            </div>
            
            <div class="grid {{ $payment_method === 'cash' ? 'grid-cols-2' : 'grid-cols-1' }} gap-3 mb-4">
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-bold mb-1">Metode Bayar</label>
                    <select wire:model.live="payment_method" class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm">
                        <option value="cash">Tunai (Cash)</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                @if($payment_method === 'cash')
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-bold mb-1">Nominal Bayar</label>
                    <input type="number" wire:model.live="paid_amount" class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm" placeholder="0" />
                </div>
                @endif
            </div>

            @if($payment_method === 'cash' && $paid_amount && $paid_amount >= $this->grandTotal)
            <div class="flex justify-between items-center mb-4 p-2 bg-green-50 rounded-lg text-green-700 border border-green-100">
                <span class="text-xs font-medium uppercase">Kembalian</span>
                <span class="font-bold">Rp {{ number_format($paid_amount - $this->grandTotal, 0, ',', '.') }}</span>
            </div>
            @endif

            <button wire:click="checkout" wire:loading.attr="disabled" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium transition flex items-center justify-center gap-2">
                <span wire:loading.remove>{{ $payment_method === 'qris' ? 'Bayar QRIS' : 'Proses Pembayaran' }}</span>
                <span wire:loading>Memproses...</span>
            </button>
        </div>
    </div>

    <!-- QRIS Modal -->
    @if($showQRIS)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl text-center transform transition-all scale-100 animate-in fade-in zoom-in duration-300">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Scan QRIS</h3>
                <button wire:click="$set('showQRIS', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="bg-indigo-50 p-4 rounded-xl mb-4">
                <p class="text-xs text-indigo-600 font-bold uppercase mb-1">Total Tagihan</p>
                <p class="text-2xl font-black text-indigo-900">Rp {{ number_format($this->grandTotal, 0, ',', '.') }}</p>
            </div>

            <div class="w-full aspect-square bg-white border-4 border-indigo-100 rounded-xl overflow-hidden mb-6">
                <img src="/images/qris.png" alt="QRIS Code" class="w-full h-full object-contain">
            </div>

            <button wire:click="confirmQRISPayment" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 transition">
                Konfirmasi Sudah Bayar
            </button>
            
            <p class="mt-4 text-[10px] text-gray-400 italic">Pastikan pelanggan telah melakukan pembayaran sebelum konfirmasi.</p>
        </div>
    </div>
    @endif

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('print-receipt', (event) => {
                const transactionId = event.transactionId;
                const url = `/print-receipt/${transactionId}`;
                window.open(url, '_blank', 'width=400,height=600');
            });
        });
    </script>
</div>
</div>
