<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <a href="/" class="inline-flex items-center gap-1 text-sm font-bold text-indigo-600 hover:text-indigo-800 mb-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
            <h1 class="text-3xl font-black text-gray-900">Histori Transaksi</h1>
            <p class="text-gray-500">Cek kembali semua pesanan dan cetak ulang struk jika diperlukan.</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Filters -->
        <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row gap-4 bg-gray-50/50">
            <div class="flex-1">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nomor invoice atau nama pelanggan..." class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm" />
            </div>
            <div class="w-full md:w-48">
                <input type="date" wire:model.live="date_filter" class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm" />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-white text-[10px] uppercase font-bold text-gray-400 border-b border-gray-50">
                    <tr>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Invoice</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transactions as $tx)
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $tx->created_at->format('d/m/Y') }}
                            <span class="block text-[10px] text-gray-400">{{ $tx->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-indigo-900">{{ $tx->invoice_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $tx->customer_name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 text-[9px] font-bold rounded-full {{ $tx->payment_method === 'qris' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600' }} uppercase">
                                {{ $tx->payment_method }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-black text-gray-900">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <button onclick="reprintReceipt('{{ $tx->id }}')" class="px-4 py-2 bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2 mx-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                CETAK STRUK
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">Tidak ada histori transaksi ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-gray-50">
            {{ $transactions->links() }}
        </div>
    </div>

    <script>
        function reprintReceipt(id) {
            const url = `/print-receipt/${id}`;
            window.open(url, '_blank', 'width=400,height=600');
        }
    </script>
</div>
