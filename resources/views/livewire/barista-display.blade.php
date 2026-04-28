<div class="h-full flex flex-col bg-gray-50" wire:poll.5s>
    <!-- Header -->
    <div class="bg-indigo-900 text-white p-4 flex justify-between items-center shadow-lg">
        <div class="flex items-center gap-3">
            <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <div>
                <h1 class="text-xl font-black tracking-wider">LAYAR BARISTA (KDS)</h1>
                <p class="text-xs text-indigo-300">Auto-refresh setiap 5 detik • {{ now()->format('d M Y - H:i') }}</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <span class="px-3 py-1 bg-indigo-800 rounded-full text-xs font-bold border border-indigo-700">
                <span class="text-indigo-300">Antrean:</span> {{ count($pendingOrders) }} Pesanan
            </span>
            <a href="/kasir" class="text-xs font-bold text-indigo-300 hover:text-white transition">← Kembali ke Kasir</a>
        </div>
    </div>

    <!-- Order Grid -->
    <div class="flex-1 overflow-y-auto p-6">
        @if(session()->has('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl font-bold flex items-center gap-3 shadow-sm border border-green-200" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 items-start">
            @forelse($pendingOrders as $order)
            <div class="bg-white rounded-2xl shadow-sm border-2 {{ $order->order_type === 'dine-in' ? 'border-indigo-100' : 'border-emerald-100' }} overflow-hidden flex flex-col h-full transform transition hover:scale-[1.02]">
                <!-- Card Header -->
                <div class="{{ $order->order_type === 'dine-in' ? 'bg-indigo-50' : 'bg-emerald-50' }} p-4 border-b border-gray-100 flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-black text-gray-900">{{ $order->invoice_number }}</h2>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $order->order_type === 'dine-in' ? 'bg-indigo-600 text-white' : 'bg-emerald-600 text-white' }}">
                                {{ $order->order_type }}
                            </span>
                            @if($order->order_type === 'dine-in' && $order->table_number)
                            <span class="text-sm font-bold text-gray-700">Meja: {{ $order->table_number }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-gray-500 font-medium">{{ $order->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <!-- Customer Name -->
                @if($order->customer_name)
                <div class="px-4 py-2 bg-gray-50 border-b border-gray-100 text-sm">
                    <span class="text-gray-500 text-xs uppercase font-bold">Pelanggan:</span> 
                    <span class="font-bold text-gray-800 ml-1">{{ $order->customer_name }}</span>
                </div>
                @endif

                <!-- Order Items -->
                <div class="flex-1 p-4 space-y-4">
                    @foreach($order->details as $detail)
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center font-black text-indigo-900 flex-shrink-0">
                            {{ $detail->quantity }}x
                        </div>
                        <div class="flex-1 pt-1">
                            <h4 class="font-bold text-gray-800 text-sm">{{ $detail->product->name }}</h4>
                            @if($detail->notes)
                            <p class="text-xs text-red-600 font-bold mt-1 bg-red-50 p-2 rounded border border-red-100">
                                ⚠️ {{ $detail->notes }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Card Footer (Action) -->
                <div class="p-4 border-t border-gray-100 bg-gray-50 mt-auto">
                    <button wire:click="markAsCompleted({{ $order->id }})" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-black text-lg transition shadow-lg shadow-indigo-200">
                        SELESAI DIBUAT
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-full h-64 flex flex-col items-center justify-center text-gray-400">
                <svg class="w-20 h-20 mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-xl font-medium">Belum ada antrean pesanan baru.</p>
                <p class="text-sm mt-1">Dapur sedang santai, nikmati kopimu! ☕</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
