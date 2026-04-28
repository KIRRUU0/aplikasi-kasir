<div class="w-full max-w-md p-8 bg-white rounded-3xl shadow-2xl">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-black text-indigo-900 tracking-tighter mb-2">Toko <span class="text-indigo-500">Kopi</span></h1>
        <p class="text-gray-500 text-sm">Silakan masuk untuk mengelola kasir Anda.</p>
    </div>

    @if(session()->has('error'))
        <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-xl text-sm font-medium border border-red-100 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="login" class="space-y-5">
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Email</label>
            <input type="email" wire:model="email" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="email@toko.com" />
            @error('email') <span class="text-red-500 text-xs ml-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Password</label>
            <input type="password" wire:model="password" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="••••••••" />
            @error('password') <span class="text-red-500 text-xs ml-1">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-lg shadow-xl shadow-indigo-200 transition-all transform active:scale-95 mt-4">
            Masuk Sekarang
        </button>
    </form>

    <div class="mt-8 text-center text-[10px] text-gray-400 uppercase tracking-widest">
        &copy; {{ date('Y') }} Toko Kopi - Sistem Kasir Modern
    </div>
</div>
