@extends('layouts.app')
@section('title', 'MusicStore — Flagship Boutique & Classical Instrument Gallery')

@section('content')
<div class="bg-white text-neutral-900">

    <!-- =====================================================================
         SECTION 1: EDITORIAL HERO SHOWCASE
    ====================================================================== -->
    <section class="relative bg-[#f8f7f4] border-b border-stone-200 overflow-hidden">
        <!-- Dekorasi Garis Halus Latar -->
        <div class="max-w-7xl mx-auto px-6 py-14 md:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Kolom Kiri: Narasi Editorial (7 Kolom) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2.5 bg-white border border-stone-200 px-3.5 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-[#1b5e3a]"></span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#6b4f3a]">
                            Established Boutique • Official Flagship Store
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-neutral-900 leading-[1.1] tracking-tight">
                        Harmoni Kayu Pilihan &amp;
                        <span class="font-serif italic font-normal text-[#6b4f3a]">Presisi Akustik</span>
                        Kelas Konser.
                    </h1>

                    <p class="text-sm sm:text-base text-neutral-600 max-w-2xl leading-relaxed">
                        Setiap instrumen di MusicStore melalui kurasi ketat dan kalibrasi luthier profesional—mulai dari gitar elektrik &amp; akustik boutique, grand piano konservatori, bass, drum studio, hingga biola dan saxophone orkestra.
                    </p>

                    <!-- Tombol CTA Utama -->
                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="#katalog-utama"
                           class="bg-neutral-900 hover:bg-[#6b4f3a] text-white text-xs font-bold uppercase tracking-[0.2em] px-8 py-4 rounded-full transition duration-300 shadow-sm">
                            Jelajahi Katalog ↓
                        </a>
                        <a href="#kategori-galeri"
                           class="bg-white hover:bg-stone-100 border border-stone-300 text-neutral-900 text-xs font-bold uppercase tracking-[0.2em] px-7 py-4 rounded-full transition duration-300">
                            Lihat Kategori
                        </a>
                    </div>

                    <!-- Bar Statistik Kurasi -->
                    <div class="pt-6 border-t border-stone-200/90 grid grid-cols-3 gap-6 max-w-lg">
                        <div>
                            <span class="block text-xl sm:text-2xl font-extrabold text-neutral-900">100%</span>
                            <span class="text-[11px] text-neutral-500 uppercase tracking-wider font-medium">Original &amp; Resmi</span>
                        </div>
                        <div>
                            <span class="block text-xl sm:text-2xl font-extrabold text-[#6b4f3a]">6 Divisi</span>
                            <span class="text-[11px] text-neutral-500 uppercase tracking-wider font-medium">Instrumen Lengkap</span>
                        </div>
                        <div>
                            <span class="block text-xl sm:text-2xl font-extrabold text-[#1b5e3a]">Luthier QC</span>
                            <span class="text-[11px] text-neutral-500 uppercase tracking-wider font-medium">Lolos Kalibrasi</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Komposisi Bingkai Galeri Berlapis (5 Kolom) -->
                <div class="lg:col-span-5 relative">
                    <div class="bg-white border border-stone-200 p-4 shadow-sm">
                        <div class="aspect-[4/5] w-full overflow-hidden bg-stone-100 relative">
                            <img src="https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=900&q=85"
                                 alt="MusicStore Studio Collection"
                                 class="w-full h-full object-cover object-center">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-200 block">
                                    Signature Series 2026
                                </span>
                                <p class="font-serif italic text-lg">
                                    "Crafted for Tone, Built for Generations."
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Melayang Kecil di Sudut Kiri Bawah -->
                    <div class="hidden sm:block absolute -bottom-5 -left-6 bg-[#6b4f3a] text-white px-5 py-4 shadow-md max-w-[210px]">
                        <span class="text-[10px] uppercase tracking-[0.2em] text-stone-200 block">Voucher Member</span>
                        <p class="font-extrabold text-sm mt-0.5">Kode: MUSIK10</p>
                        <p class="text-[11px] text-stone-200 mt-0.5">Potongan 10% semua instrumen saat checkout.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 2: BRAND & CRAFTSMANSHIP STRIP
    ====================================================================== -->
    <section class="border-b border-stone-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-6 text-[11px] font-bold uppercase tracking-[0.22em] text-neutral-400">
                <span class="hover:text-neutral-900 transition">CORT BOUTIQUE</span>
                <span>•</span>
                <span class="hover:text-neutral-900 transition">FENDER CUSTOM</span>
                <span>•</span>
                <span class="hover:text-neutral-900 transition">GIBSON USA</span>
                <span>•</span>
                <span class="hover:text-neutral-900 transition">TAYLOR ACOUSTICS</span>
                <span>•</span>
                <span class="hover:text-neutral-900 transition">YAMAHA CONSERVATORY</span>
                <span>•</span>
                <span class="hover:text-neutral-900 transition">SELMER PARIS</span>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 3: VISUAL CATEGORY SHOWCASE (6 DIVISI INSTRUMEN)
    ====================================================================== -->
    <section id="kategori-galeri" class="max-w-7xl mx-auto px-6 py-16">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#6b4f3a]">Eksplorasi Berdasarkan Divisi</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-neutral-900 mt-1">Galeri Kategori Instrumen</h2>
            </div>
            <p class="text-xs text-neutral-500 max-w-md">
                Pilih divisi alat musik untuk menyaring katalog berdasarkan karakter suara dan kebutuhan panggung maupun studio Anda.
            </p>
        </div>

@php
            $categoryVisuals = [
                'gitar-bass' => [
                    'img' => 'https://images.unsplash.com/photo-1462965326201-d02e4f455804?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Strings & Low End',
                ],
                'gitar-elektrik' => [
                    'img' => 'https://images.unsplash.com/photo-1550291652-6ea9114a47b1?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Solid Body & Hollow',
                ],
                'gitar-akustik' => [
                    'img' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Dreadnought & Nylon',
                ],
                'gitar-akustik-klasik' => [
                    'img' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Spruce, Cedar & Nylon',
                ],
                'keyboard-piano' => [
                    'img' => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Grand Piano & Synth',
                ],
                'piano-keyboard' => [
                    'img' => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Grand, Upright & Synth',
                ],
                'bass-elektrik' => [
                    'img' => 'https://images.unsplash.com/photo-1462965326201-d02e4f455804?auto=format&fit=crop&w=700&q=80',
                    'sub' => '4-String & 5-String',
                ],
                'drum-perkusi' => [
                    'img' => 'https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Acoustic Kit & V-Drums',
                ],
                'audio-amplifier' => [
                    'img' => 'https://images.unsplash.com/photo-1520166012956-add9ba0835cb?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Tube Amps & Pedal FX',
                ],
                'amplifier-efek' => [
                    'img' => 'https://images.unsplash.com/photo-1520166012956-add9ba0835cb?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Tube Amps & Pedal FX',
                ],
                'biola-saxophone' => [
                    'img' => 'https://images.unsplash.com/photo-1612225330812-01a9c6b355ec?auto=format&fit=crop&w=700&q=80',
                    'sub' => 'Strings & Brass Winds',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $cat)
                @php
                    $visual = $categoryVisuals[$cat->slug] ?? [
                        'img' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=700&q=80',
                        'sub' => 'Koleksi Instrumen Pilihan',
                    ];
                @endphp
                <a href="{{ route('home', ['category' => $cat->slug]) }}#katalog-utama"
                   class="group relative bg-[#f8f7f4] border border-stone-200 hover:border-[#6b4f3a] p-3 transition-all duration-300 block">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-stone-900 relative">
                        <img src="{{ $visual['img'] }}"
                             alt="{{ $cat->nama_kategori }}"
                             loading="lazy"
                             class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between text-white">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-200 block">
                                    {{ $visual['sub'] }}
                                </span>
                                <h3 class="text-lg font-extrabold tracking-tight mt-0.5">
                                    {{ $cat->nama_kategori }}
                                </h3>
                            </div>
                            <span class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-xs flex items-center justify-center text-xs group-hover:bg-[#6b4f3a] transition">
                                →
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- =====================================================================
         SECTION 4: KATALOG UTAMA INSTRUMEN (FRAME STUDIO 4:5 SERAGAM)
    ====================================================================== -->
    <section id="katalog-utama" class="bg-[#f8f7f4] border-y border-stone-200 py-16">
        <div class="max-w-7xl mx-auto px-6 space-y-8">

            <!-- Header Katalog & Bar Filter Pill -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 border-b border-stone-300/80 pb-6">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#6b4f3a]">
                        Curated Showroom Inventory
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-neutral-900 mt-1">
                        @if(request('search'))
                            Hasil Pencarian: "{{ request('search') }}"
                        @elseif(request('category'))
                            Kategori: {{ $categories->firstWhere('slug', request('category'))->nama_kategori ?? 'Instrumen' }}
                        @else
                            Seluruh Koleksi Instrumen
                        @endif
                    </h2>
                    <p class="text-xs text-neutral-500 mt-1">
                        Menampilkan <strong>{{ $products->count() }}</strong> unit instrumen siap kirim dengan kemasan kayu aman.
                    </p>
                </div>

                <!-- Filter Kategori Interaktif -->
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('home') }}#katalog-utama"
                       class="px-4 py-2 rounded-full text-xs font-bold transition {{ !request('category') && !request('search') ? 'bg-neutral-900 text-white shadow-xs' : 'bg-white text-neutral-600 border border-stone-300 hover:border-neutral-900' }}">
                        Semua ({{ \App\Models\Product::count() }})
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('home', ['category' => $category->slug]) }}#katalog-utama"
                           class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('category') == $category->slug ? 'bg-[#6b4f3a] text-white shadow-xs' : 'bg-white text-neutral-600 border border-stone-300 hover:border-[#6b4f3a]' }}">
                            {{ $category->nama_kategori }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Notifikasi Sukses Tambah Keranjang -->
            @if(session('success'))
                <div class="bg-[#1b5e3a]/10 border-l-4 border-[#1b5e3a] text-[#1b5e3a] p-4 text-xs font-semibold flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('cart.index') }}" class="underline font-bold uppercase tracking-wider">Lihat Keranjang →</a>
                </div>
            @endif

            <!-- Grid Kartu Produk -->
            @if($products->isEmpty())
                <div class="bg-white border border-stone-200 p-16 text-center space-y-4">
                    <p class="text-sm font-semibold text-neutral-700">
                        Maaf, instrumen dengan kriteria tersebut tidak ditemukan di katalog saat ini.
                    </p>
                    <a href="{{ route('home') }}#katalog-utama"
                       class="inline-block bg-neutral-900 text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full hover:bg-[#6b4f3a] transition">
                        Tampilkan Semua Koleksi
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
                    @foreach($products as $product)
                        <article class="group bg-white border border-stone-200 hover:border-[#6b4f3a] transition-all duration-300 flex flex-col justify-between shadow-2xs hover:shadow-md">

                            <!-- Bagian Atas: Bingkai Foto Studio 4:5 -->
                            <div>
                                <div class="p-3.5 pb-0">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="relative block aspect-[4/5] w-full bg-[#f8f7f4] border border-stone-200/80 overflow-hidden">

                                        <!-- Badge Diskon / Stok -->
                                        <div class="absolute top-3 left-3 right-3 z-10 flex justify-between items-start pointer-events-none">
                                            @if($product->harga_diskon)
                                                @php
                                                    $persen = round((($product->harga_awal - $product->harga_diskon) / $product->harga_awal) * 100);
                                                @endphp
                                                <span class="bg-white/95 border border-amber-600 text-amber-800 text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow-2xs">
                                                    Hemat {{ $persen }}%
                                                </span>
                                            @else
                                                <span></span>
                                            @endif

                                            @if($product->stok <= 3 && $product->stok > 0)
                                                <span class="bg-neutral-900/85 text-white text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full">
                                                    Sisa {{ $product->stok }}
                                                </span>
                                            @elseif($product->stok == 0)
                                                <span class="bg-red-600 text-white text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full">
                                                    Habis
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Gambar Produk Proporsional -->
                                        <img src="{{ $product->gambar ?? 'https://placehold.co/600x750?text=MusicStore' }}"
                                             alt="{{ $product->nama_produk }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out">

                                        <!-- Overlay Hover Subtle -->
                                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-center">
                                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-white">
                                                Lihat Spesifikasi Detail
                                            </span>
                                        </div>
                                    </a>
                                </div>

                                <!-- Info Kategori, Judul & Cuplikan Deskripsi -->
                                <div class="px-5 pt-4 pb-3 space-y-1.5">
                                    <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.18em] text-[#6b4f3a]">
                                        <span>{{ $product->category->nama_kategori }}</span>
                                        <span class="text-stone-400">Stok: {{ $product->stok }}</span>
                                    </div>

                                    <h3 class="font-bold text-sm text-neutral-900 group-hover:text-[#6b4f3a] transition line-clamp-2 leading-snug min-h-[2.5rem]">
                                        <a href="{{ route('products.show', $product) }}">
                                            {{ $product->nama_produk }}
                                        </a>
                                    </h3>

                                    <p class="text-[11px] text-neutral-500 line-clamp-2 leading-relaxed">
                                        {{ $product->deskripsi }}
                                    </p>
                                </div>
                            </div>

                            <!-- Bagian Bawah: Harga & Tombol Aksi -->
                            <div class="px-5 pb-5 pt-3.5 border-t border-stone-100 space-y-3">
                                <div class="flex items-baseline justify-between">
                                    @if($product->harga_diskon)
                                        <div>
                                            <span class="block text-[11px] text-neutral-400 line-through">
                                                Rp {{ number_format($product->harga_awal, 0, ',', '.') }}
                                            </span>
                                            <span class="font-extrabold text-base text-[#1b5e3a]">
                                                Rp {{ number_format($product->harga_diskon, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @else
                                        <div>
                                            <span class="block text-[10px] text-neutral-400 uppercase tracking-wider">Harga Resmi</span>
                                            <span class="font-extrabold text-base text-neutral-900">
                                                Rp {{ number_format($product->harga_awal, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Bar Tombol Detail + Quick Add Cart -->
                                <div class="grid grid-cols-12 gap-2 pt-1">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="col-span-5 text-center bg-[#f8f7f4] hover:bg-stone-200 border border-stone-300 text-neutral-800 text-[11px] font-bold uppercase tracking-wider py-2.5 rounded-full transition">
                                        Detail
                                    </a>

                                    @if($product->stok > 0)
                                        @auth
                                            <form action="{{ route('cart.add', $product) }}" method="POST" class="col-span-7">
                                                @csrf
                                                <input type="hidden" name="jumlah_item" value="1">
                                                <button type="submit"
                                                        class="w-full bg-neutral-900 hover:bg-[#1b5e3a] text-white text-[11px] font-bold uppercase tracking-wider py-2.5 rounded-full transition cursor-pointer">
                                                    + Keranjang
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}"
                                               class="col-span-7 text-center bg-neutral-900 hover:bg-[#6b4f3a] text-white text-[11px] font-bold uppercase tracking-wider py-2.5 rounded-full transition">
                                                Beli Sekarang
                                            </a>
                                        @endauth
                                    @else
                                        <button disabled
                                                class="col-span-7 bg-stone-200 text-stone-400 text-[11px] font-bold uppercase tracking-wider py-2.5 rounded-full cursor-not-allowed">
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>
                            </div>

                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- =====================================================================
         SECTION 5: LUTHIER ATELIER & ACOUSTIC HERITAGE EDITORIAL
    ====================================================================== -->
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-[#f8f7f4] border border-stone-200 p-2.5">
                        <div class="aspect-[3/4] overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1541689592655-f5f52825a3b8?auto=format&fit=crop&w=600&q=80"
                                 alt="Acoustic Wood Selection"
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="bg-[#f8f7f4] border border-stone-200 p-2.5 mt-8">
                        <div class="aspect-[3/4] overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=600&q=80"
                                 alt="Orchestral Craftsmanship"
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6">
                <span class="text-xs font-bold uppercase tracking-[0.22em] text-[#6b4f3a]">
                    The Atelier Standard
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-neutral-900 leading-tight">
                    Dikalibrasi Sebelum Tiba di Tangan Musisi.
                </h2>
                <p class="text-sm text-neutral-600 leading-relaxed">
                    Kami memahami bahwa instrumen musik bukan sekadar produk, melainkan partner ekspresi. Sebelum dikirimkan ke alamat Anda, setiap gitar, bass, piano, maupun instrumen tiup dan gesek melewati inspeksi kelembapan ruang, penyetelan intonasi, dan pengemasan peti kayu berstandar kargo ekspedisi.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="bg-[#f8f7f4] border border-stone-200 p-4">
                        <h4 class="font-bold text-xs uppercase tracking-wider text-neutral-900">Tonewood Pilihan</h4>
                        <p class="text-xs text-neutral-500 mt-1">Sitka Spruce, Indian Rosewood, dan Maple terkurasi untuk resonansi optimal.</p>
                    </div>
                    <div class="bg-[#f8f7f4] border border-stone-200 p-4">
                        <h4 class="font-bold text-xs uppercase tracking-wider text-neutral-900">Asuransi &amp; Kargo Aman</h4>
                        <p class="text-xs text-neutral-500 mt-1">Dukungan SiCepat Cargo khusus alat musik dengan perlindungan penuh.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 6: PROMO VOUCHER BANNER (INTERAKTIF SALIN KODE)
    ====================================================================== -->
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="bg-[#6b4f3a] text-white p-8 md:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-8 border border-[#523b2a]">
            <div class="space-y-2 max-w-xl">
                <span class="text-[11px] font-bold uppercase tracking-[0.25em] text-amber-200">
                    Privilege Member MusicStore
                </span>
                <h3 class="text-2xl md:text-3xl font-extrabold">
                    Nikmati Potongan Langsung 10% Untuk Seluruh Instrumen.
                </h3>
                <p class="text-xs sm:text-sm text-stone-200 leading-relaxed">
                    Masukkan kode promo <strong class="text-white underline">MUSIK10</strong> pada halaman konfirmasi checkout untuk mendapatkan potongan otomatis pada total belanja Anda.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
                <div class="bg-white/10 border border-white/30 px-6 py-3.5 text-center">
                    <span class="block text-[10px] uppercase tracking-widest text-stone-200">Kode Promo</span>
                    <span id="kodePromoText" class="font-mono font-extrabold text-lg tracking-widest">MUSIK10</span>
                </div>
                <button type="button" onclick="salinKodePromo()"
                        id="btnSalinPromo"
                        class="bg-white hover:bg-stone-100 text-neutral-900 text-xs font-bold uppercase tracking-widest px-6 py-4 transition cursor-pointer">
                    Salin Kode
                </button>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 7: 4 PILAR JAMINAN LAYANAN BOUTIQUE
    ====================================================================== -->
    <section class="bg-[#f8f7f4] border-t border-stone-200">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-xs">
            <div class="space-y-1.5">
                <span class="text-[#6b4f3a] font-extrabold uppercase tracking-widest block">01 / Garansi Resmi</span>
                <h4 class="font-bold text-sm text-neutral-900">Sertifikat Keaslian Pabrikan</h4>
                <p class="text-neutral-500 leading-relaxed">Seluruh unit dilengkapi kartu garansi resmi distributor Indonesia hingga 1 tahun.</p>
            </div>
            <div class="space-y-1.5">
                <span class="text-[#6b4f3a] font-extrabold uppercase tracking-widest block">02 / Setup Gratis</span>
                <h4 class="font-bold text-sm text-neutral-900">Inspeksi &amp; Intonasi Luthier</h4>
                <p class="text-neutral-500 leading-relaxed">Penyetelan action senar, truss rod, dan kelistrikan sebelum proses pengiriman.</p>
            </div>
            <div class="space-y-1.5">
                <span class="text-[#6b4f3a] font-extrabold uppercase tracking-widest block">03 / Kargo Terlindungi</span>
                <h4 class="font-bold text-sm text-neutral-900">Pengiriman Ekspedisi Khusus</h4>
                <p class="text-neutral-500 leading-relaxed">Pilihan JNE, J&amp;T, dan SiCepat Cargo untuk keamanan instrumen berukuran besar.</p>
            </div>
            <div class="space-y-1.5">
                <span class="text-[#6b4f3a] font-extrabold uppercase tracking-widest block">04 / Transaksi Instan</span>
                <h4 class="font-bold text-sm text-neutral-900">Nota Digital &amp; Pelacakan</h4>
                <p class="text-neutral-500 leading-relaxed">Invoice otomatis siap cetak dengan riwayat pesanan tersimpan di akun member.</p>
            </div>
        </div>
    </section>

</div>

<script>
    function salinKodePromo() {
        const kode = document.getElementById('kodePromoText').innerText;
        navigator.clipboard.writeText(kode).then(() => {
            const btn = document.getElementById('btnSalinPromo');
            btn.innerText = 'Tersalin ✓';
            btn.classList.add('bg-[#1b5e3a]', 'text-white');
            btn.classList.remove('bg-white', 'text-neutral-900');
            setTimeout(() => {
                btn.innerText = 'Salin Kode';
                btn.classList.remove('bg-[#1b5e3a]', 'text-white');
                btn.classList.add('bg-white', 'text-neutral-900');
            }, 2500);
        });
    }
</script>
@endsection