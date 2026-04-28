<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Toko Kopi' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-gray-100 font-sans text-gray-900 antialiased h-screen flex overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-900 text-white flex flex-col shadow-2xl z-50">
            <div class="h-16 flex items-center justify-center border-b border-indigo-800">
                <h1 class="text-2xl font-bold tracking-widest text-indigo-300">Toko <span class="text-white">Kopi</span></h1>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                @if(auth()->user()->role !== 'owner')
                <a href="/kasir" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->is('kasir') ? 'bg-indigo-800 text-white' : 'text-indigo-200' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Kasir
                </a>
                <a href="/shift-closing" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->is('shift-closing') ? 'bg-indigo-800 text-white' : 'text-indigo-200' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Tutup Shift
                </a>
                @endif
                <a href="/barista" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->is('barista') ? 'bg-indigo-800 text-white' : 'text-indigo-200' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Dapur (Barista)
                </a>
                <a href="/transactions" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->is('transactions') ? 'bg-indigo-800 text-white' : 'text-indigo-200' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Transaksi
                </a>

                @if(auth()->user()->role === 'owner')
                <a href="/products" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->is('products') ? 'bg-indigo-800 text-white' : 'text-indigo-200' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Produk
                </a>
                <a href="/expenses" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->is('expenses') ? 'bg-indigo-800 text-white' : 'text-indigo-200' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Pengeluaran
                </a>
                <a href="/report" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->is('report') ? 'bg-indigo-800 text-white' : 'text-indigo-200' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Laporan
                </a>
                @endif
            </nav>

            <div class="p-4 border-t border-indigo-800">
                <div class="flex items-center gap-3 px-4 py-3 mb-2">
                    <div class="w-8 h-8 rounded-full bg-indigo-700 flex items-center justify-center font-bold text-xs">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-indigo-400 uppercase tracking-tighter">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 rounded-lg text-indigo-300 hover:bg-red-500 hover:text-white transition text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout Akun
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50">
            <!-- Mobile Header -->
            <header class="md:hidden bg-indigo-900 text-white p-4 flex justify-between items-center shadow-md">
                <h1 class="text-xl font-bold">Toko <span class="text-indigo-300">Kopi</span></h1>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-1 text-indigo-300 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 pb-24 md:pb-8">
                {{ $slot }}
            </div>

            <!-- Mobile Bottom Nav -->
            <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 flex justify-around p-2 z-40 shadow-[0_-4px_10px_rgba(0,0,0,0.05)]">
                @if(auth()->user()->role !== 'owner')
                <a href="/kasir" class="flex flex-col items-center p-2 rounded-xl transition {{ request()->is('kasir') ? 'text-indigo-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="text-[10px] mt-1 font-bold">KASIR</span>
                </a>
                <a href="/shift-closing" class="flex flex-col items-center p-2 rounded-xl transition {{ request()->is('shift-closing') ? 'text-indigo-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span class="text-[10px] mt-1 font-bold">SHIFT</span>
                </a>
                @endif
                <a href="/barista" class="flex flex-col items-center p-2 rounded-xl transition {{ request()->is('barista') ? 'text-indigo-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span class="text-[10px] mt-1 font-bold">DAPUR</span>
                </a>
                <a href="/transactions" class="flex flex-col items-center p-2 rounded-xl transition {{ request()->is('transactions') ? 'text-indigo-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    <span class="text-[10px] mt-1 font-bold">HISTORI</span>
                </a>
                <a href="/products" class="flex flex-col items-center p-2 rounded-xl transition {{ request()->is('products') ? 'text-indigo-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span class="text-[10px] mt-1 font-bold">PRODUK</span>
                </a>
                @if(auth()->user()->role === 'owner')
                <a href="/expenses" class="flex flex-col items-center p-2 rounded-xl transition {{ request()->is('expenses') ? 'text-indigo-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-[10px] mt-1 font-bold">BIAYA</span>
                </a>
                <a href="/report" class="flex flex-col items-center p-2 rounded-xl transition {{ request()->is('report') ? 'text-indigo-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="text-[10px] mt-1 font-bold">LAPORAN</span>
                </a>
                @endif
            </nav>
        </main>

        @livewireScripts
    </body>
</html>
