<div class="max-w-4xl mx-auto py-8 px-4 h-full overflow-y-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-black text-gray-900">Tutup Shift Kasir</h1>
            <p class="text-gray-500">Hitung total uang fisik di laci dan cocokkan dengan sistem sebelum Anda menyelesaikan shift.</p>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Form Section -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6 border-b border-gray-100 pb-4">Laporan Hari Ini</h2>
            
            <div class="bg-indigo-50 rounded-xl p-6 text-center mb-6 border border-indigo-100">
                <p class="text-sm text-indigo-600 font-bold uppercase tracking-widest mb-1">Total Tunai Seharusnya</p>
                <p class="text-4xl font-black text-indigo-900">Rp {{ number_format($this->expected_cash, 0, ',', '.') }}</p>
            </div>

            <form wire:submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Total Uang Fisik di Laci Kasir (Rp)</label>
                    <input type="number" wire:model.live="actual_cash" class="w-full px-4 py-3 text-lg font-bold rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" placeholder="Contoh: 1500000" />
                    @error('actual_cash') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                @if(is_numeric($actual_cash))
                    @if($this->difference == 0)
                        <div class="p-4 bg-green-50 text-green-700 rounded-xl border border-green-100 text-center font-bold">
                            Uang Pas! (Sesuai dengan sistem)
                        </div>
                    @elseif($this->difference > 0)
                        <div class="p-4 bg-yellow-50 text-yellow-700 rounded-xl border border-yellow-100 text-center font-bold">
                            Uang Lebih: + Rp {{ number_format($this->difference, 0, ',', '.') }}
                        </div>
                    @else
                        <div class="p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 text-center font-bold">
                            Uang Kurang: Rp {{ number_format($this->difference, 0, ',', '.') }}
                        </div>
                    @endif
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <textarea wire:model="notes" rows="2" class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm" placeholder="Misal: Kurang kembalian 500 perak disumbangkan"></textarea>
                </div>

                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-black text-lg transition shadow-xl shadow-indigo-200 mt-4 flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Simpan Tutup Shift
                </button>
            </form>
        </div>

        <!-- History Section -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6 border-b border-gray-100 pb-4">Histori Shift Hari Ini</h2>
            
            <div class="space-y-4">
                @forelse($todayReports as $report)
                <div class="p-4 rounded-xl border {{ $report->difference == 0 ? 'border-green-100 bg-green-50/30' : ($report->difference > 0 ? 'border-yellow-100 bg-yellow-50/30' : 'border-red-100 bg-red-50/30') }}">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-bold text-gray-800">{{ $report->cashier_name }}</span>
                        <span class="text-xs text-gray-500">{{ $report->created_at->format('H:i') }}</span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1">
                        <div class="flex justify-between">
                            <span>Sistem:</span>
                            <span class="font-semibold">Rp {{ number_format($report->expected_cash, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Fisik:</span>
                            <span class="font-semibold">Rp {{ number_format($report->actual_cash, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between font-bold pt-1 border-t border-gray-200/50 mt-1">
                            <span>Selisih:</span>
                            <span class="{{ $report->difference == 0 ? 'text-green-600' : ($report->difference > 0 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ $report->difference > 0 ? '+' : '' }}Rp {{ number_format($report->difference, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @if($report->notes)
                    <div class="mt-2 text-xs text-gray-500 italic bg-white/50 p-2 rounded">
                        "{{ $report->notes }}"
                    </div>
                    @endif
                </div>
                @empty
                <div class="text-center py-8 text-gray-400 italic">
                    Belum ada shift yang ditutup hari ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
