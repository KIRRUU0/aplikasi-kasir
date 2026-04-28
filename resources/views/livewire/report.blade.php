<div class="max-w-7xl mx-auto py-8 px-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div class="flex flex-col sm:flex-row items-center gap-4">
            <div>
                <h1 class="text-3xl font-black text-gray-900">Dashboard Owner</h1>
                <p class="text-gray-500">Pantau performa Coffee Shop Anda secara real-time.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="/products" class="px-4 py-2 border border-gray-200 bg-white text-gray-700 rounded-xl text-xs font-bold hover:bg-gray-50 transition flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    KELOLA PRODUK
                </a>
                <a href="/expenses" class="px-4 py-2 border border-gray-200 bg-white text-gray-700 rounded-xl text-xs font-bold hover:bg-gray-50 transition flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    CATAT BIAYA
                </a>
                <button wire:click="export" wire:loading.attr="disabled" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition flex items-center gap-2 shadow-lg shadow-emerald-200">
                    <span wire:loading.remove wire:target="export" class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        UNDUH EXCEL
                    </span>
                    <span wire:loading wire:target="export">Memproses...</span>
                </button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-600 hover:text-white transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        LOGOUT
                    </button>
                </form>
            </div>
        </div>
        
        <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-gray-100">
            <input type="date" wire:model.live="start_date" class="px-3 py-2 text-xs font-bold rounded-lg border-none focus:ring-0 outline-none text-gray-600 uppercase" />
            <span class="text-gray-300 font-bold">-</span>
            <input type="date" wire:model.live="end_date" class="px-3 py-2 text-xs font-bold rounded-lg border-none focus:ring-0 outline-none text-gray-600 uppercase" />
        </div>
    </div>

    <!-- Low Stock Alert -->
    @if(count($lowStockProducts) > 0)
    <div class="mb-8 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-4">
        <div class="p-2 bg-red-100 rounded-xl text-red-600 mt-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <div class="flex-1">
            <h3 class="text-red-800 font-black text-lg mb-1">⚠️ Peringatan Stok Menipis!</h3>
            <p class="text-sm text-red-600 mb-3">Beberapa produk atau bahan baku berikut sisa stoknya tinggal sedikit (≤ 5). Segera lakukan restock agar operasional tidak terganggu.</p>
            <div class="flex flex-wrap gap-2">
                @foreach($lowStockProducts as $product)
                <a href="/products" class="inline-flex items-center gap-2 px-3 py-1 bg-white border border-red-200 rounded-lg text-xs font-bold text-red-700 hover:bg-red-50 transition shadow-sm">
                    {{ $product->name }}
                    <span class="px-1.5 py-0.5 bg-red-100 text-red-800 rounded-md">{{ $product->stock }} sisa</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Top Stats Today -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-indigo-600 p-6 rounded-3xl text-white shadow-xl shadow-indigo-100 flex items-center justify-between">
            <div>
                <p class="text-indigo-100 text-xs font-bold uppercase tracking-wider mb-1">Penjualan Hari Ini</p>
                <h3 class="text-2xl font-black">Rp {{ number_format($todayStats['sales'], 0, ',', '.') }}</h3>
                <p class="text-xs text-indigo-200 mt-2">{{ $todayStats['orders'] }} Transaksi Berhasil</p>
            </div>
            <div class="p-4 bg-white/10 rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Biaya Hari Ini</p>
                <h3 class="text-2xl font-black text-red-600">Rp {{ number_format($todayStats['expenses'], 0, ',', '.') }}</h3>
                <p class="text-xs text-gray-400 mt-2">Operasional & Bahan Baku</p>
            </div>
            <div class="p-4 bg-red-50 rounded-2xl text-red-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Laba Bersih</p>
                <h3 class="text-2xl font-black text-emerald-600">Rp {{ number_format($reportData['net_profit'], 0, ',', '.') }}</h3>
                <p class="text-xs text-gray-400 mt-2">Periode Terpilih</p>
            </div>
            <div class="p-4 bg-emerald-50 rounded-2xl text-emerald-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Revenue Details -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h4 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                    Analisis Keuangan (Periode)
                </h4>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-gray-50">
                        <span class="text-gray-500 text-sm">Total Penjualan Kotor</span>
                        <span class="font-bold text-gray-800">Rp {{ number_format($reportData['revenue']['total_sales'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-50 text-red-500">
                        <span class="text-sm">Total Modal Produk (COGS)</span>
                        <span class="font-bold">- Rp {{ number_format($reportData['costs']['cogs'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-50 text-red-500">
                        <span class="text-sm">Total Biaya Operasional</span>
                        <span class="font-bold">- Rp {{ number_format($reportData['costs']['expenses'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-4 text-emerald-600 bg-emerald-50 px-4 rounded-xl mt-4">
                        <span class="font-bold">Laba Bersih (Profit)</span>
                        <span class="text-xl font-black">Rp {{ number_format($reportData['net_profit'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800">5 Transaksi Terbaru</h4>
                    <a href="/transactions" class="text-indigo-600 text-xs font-bold hover:underline">LIHAT SEMUA</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Invoice</th>
                                <th class="px-6 py-3">Pelanggan</th>
                                <th class="px-6 py-3">Metode</th>
                                <th class="px-6 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($recentTransactions as $tx)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-xs font-medium text-gray-800">{{ $tx->invoice_number }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500">{{ $tx->customer_name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 text-[9px] font-bold rounded-full {{ $tx->payment_method === 'qris' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600' }} uppercase">
                                        {{ $tx->payment_method }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-right text-gray-800">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Dashboard -->
        <div class="space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h4 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    Menu Terlaris
                </h4>
                
                <div class="space-y-4">
                    @foreach($topProducts as $top)
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 rounded-2xl bg-gray-50 overflow-hidden">
                            @if($top->product->image)
                                <img src="{{ $top->product->image }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h5 class="text-sm font-bold text-gray-800 line-clamp-1">{{ $top->product->name }}</h5>
                            <p class="text-[10px] text-gray-400 uppercase font-bold">{{ $top->total_qty }}x Terjual</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Promotion Card -->
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-3xl p-8 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h4 class="text-xl font-black mb-2">Butuh Bantuan?</h4>
                    <p class="text-xs text-indigo-100 mb-6 leading-relaxed">Tim dukungan POSKU siap membantu operasional cafe Anda 24/7.</p>
                    <a href="#" class="inline-block px-6 py-3 bg-white text-indigo-600 rounded-2xl text-xs font-bold shadow-lg">HUBUNGI SUPPORT</a>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-10">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 18h.01m-6.01 0H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v9a2 2 0 01-2 2h-1"></path></svg>
                </div>
            </div>
        </div>
    </div>
</div>
