<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MusicStore — Official Instrument Boutique')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,600;1,800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-white text-neutral-900 flex flex-col min-h-screen antialiased">

    <!-- =====================================================================
         TOP UTILITY BAR
    ====================================================================== -->
    <div class="bg-[#f8f7f4] border-b border-stone-200 text-[11px] text-neutral-500 print:hidden">
        <div class="max-w-7xl mx-auto px-6 py-2 flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span>Authorized Dealer &amp; Luthier Studio</span>
                <span class="hidden sm:inline text-stone-300">|</span>
                <span class="hidden sm:inline text-[#1b5e3a] font-semibold">Promo Member: Kode <strong>MUSIK10</strong> Diskon 10%</span>
            </div>
            <div class="flex items-center gap-4">
                <span>Garansi Resmi Indonesia</span>
                <span class="text-stone-300">•</span>
                @auth
                    <span class="font-semibold text-neutral-800">Halo, {{ auth()->user()->name }}</span>
                @else
                    <a href="{{ route('login') }}" class="hover:text-black font-medium">Masuk Akun</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- =====================================================================
         MAIN NAVIGATION HEADER (STICKY)
    ====================================================================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-xs border-b border-stone-200 print:hidden">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-4">

            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <span class="font-serif italic font-extrabold text-2xl md:text-3xl tracking-tight text-neutral-900">
                    MusicStore
                </span>
            </a>

            <!-- Menu Navigasi Tengah -->
            <nav class="hidden lg:flex items-center gap-8 text-[11px] font-bold uppercase tracking-[0.16em] text-neutral-700">
                <a href="{{ route('home') }}"
                   class="hover:text-[#6b4f3a] transition {{ request()->routeIs('home') && !request('category') ? 'text-[#6b4f3a]' : '' }}">
                    Beranda
                </a>

                <a href="{{ route('home') }}#katalog-utama"
                   class="hover:text-[#6b4f3a] transition">
                    Katalog
                </a>

                <!-- Dropdown Divisi Instrumen -->
                <div class="relative group py-6">
                    <button type="button" class="flex items-center gap-1 hover:text-[#6b4f3a] transition uppercase tracking-[0.16em] cursor-pointer">
                        <span>Divisi Instrumen</span>
                        <svg class="w-3 h-3 text-neutral-400 group-hover:text-[#6b4f3a] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="absolute left-0 top-full w-60 bg-[#f8f7f4] border border-stone-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2 z-50">
                        @php
                            $navCategories = \App\Models\Category::orderBy('nama_kategori')->get();
                        @endphp
                        @foreach($navCategories as $navCat)
                            <a href="{{ route('home', ['category' => $navCat->slug]) }}#katalog-utama"
                               class="block px-5 py-2.5 text-[11px] font-semibold tracking-wider text-neutral-700 hover:bg-white hover:text-[#6b4f3a] transition">
                                {{ $navCat->nama_kategori }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @auth
                    <a href="{{ route('orders.index') }}"
                       class="hover:text-[#6b4f3a] transition {{ request()->routeIs('orders.*') ? 'text-[#6b4f3a]' : '' }}">
                        Pesanan Saya
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="bg-[#6b4f3a] text-white px-3.5 py-1.5 rounded-full hover:bg-[#523b2a] transition">
                            Dashboard Admin
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- Kolom Kanan: Search, Ikon Keranjang (Cart), & Akun -->
            <div class="flex items-center gap-5">
                <!-- Search Bar -->
                <form action="{{ route('home') }}" method="GET" class="hidden sm:flex items-center border-b border-stone-300 focus-within:border-neutral-900 pb-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari instrumen..."
                           class="bg-transparent text-xs text-neutral-900 placeholder-neutral-400 focus:outline-none w-32 md:w-40">
                    <button type="submit" class="text-neutral-500 hover:text-black cursor-pointer" title="Cari">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>

                <!-- Ikon Keranjang / Cart di Pojok Kanan Atas -->
                @php
                    $cartCount = auth()->check()
                        ? \App\Models\Cart::where('user_id', auth()->id())->sum('jumlah_item')
                        : 0;
                @endphp
                <a href="{{ auth()->check() ? route('cart.index') : route('login') }}"
                   class="relative p-2 text-neutral-700 hover:text-[#6b4f3a] transition {{ request()->routeIs('cart.*') ? 'text-[#6b4f3a]' : '' }}"
                   title="Keranjang Belanja">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                    </svg>
                    <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#1b5e3a] text-white text-[10px] font-extrabold flex items-center justify-center leading-none">
                        {{ $cartCount }}
                    </span>
                </a>

                <!-- Tombol Auth (Logout / Login & Daftar) -->
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-[11px] font-bold uppercase tracking-wider text-neutral-600 hover:text-red-600 transition cursor-pointer">
                            Logout
                        </button>
                    </form>
                @else
                    <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-wider">
                        <a href="{{ route('login') }}" class="text-neutral-700 hover:text-[#6b4f3a] transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-neutral-900 hover:bg-[#6b4f3a] text-white px-4 py-2 rounded-full transition">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- =====================================================================
         MAIN PAGE CONTENT
    ====================================================================== -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- =====================================================================
         EDITORIAL FOOTER
    ====================================================================== -->
    <footer class="bg-neutral-900 text-stone-300 text-xs print:hidden">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 border-b border-neutral-800">
            <div class="space-y-3 md:col-span-2">
                <span class="font-serif italic font-extrabold text-2xl text-white">MusicStore</span>
                <p class="text-stone-400 max-w-md leading-relaxed">
                    Galeri instrumen musik boutique dengan kurasi standar konser. Menyediakan gitar, piano, bass, drum, hingga instrumen orkestra bergaransi resmi.
                </p>
            </div>

            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-widest text-white text-[11px]">Navigasi</h4>
                <ul class="space-y-1.5 text-stone-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('home') }}#katalog-utama" class="hover:text-white">Katalog Instrumen</a></li>
                    <li><a href="{{ route('home') }}#kategori-galeri" class="hover:text-white">Divisi Instrumen</a></li>
                </ul>
            </div>

            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-widest text-white text-[11px]">Showroom &amp; Layanan</h4>
                <p class="text-stone-400">Studio MusicStore HQ, Jawa Barat</p>
                <p class="text-stone-400">Senin – Sabtu: 09.00 – 20.00 WIB</p>
                <p class="text-amber-300 font-semibold pt-1">Garansi Resmi &amp; Kargo Terlindungi</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col sm:flex-row justify-between items-center text-[11px] text-stone-500 gap-2">
            <span>&copy; {{ date('Y') }} MusicStore Flagship Boutique. All rights reserved.</span>
            <span>Project Akhir Pemrograman Web • Laravel 11</span>
        </div>
    </footer>

</body>
</html>