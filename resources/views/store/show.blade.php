@extends('layouts.app')
@section('title', $product->nama_produk . ' — MusicStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <!-- Breadcrumb -->
    <nav class="text-xs text-neutral-400 uppercase tracking-wider mb-8 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-black">Katalog</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-black">
            {{ $product->category->nama_kategori }}
        </a>
        <span>/</span>
        <span class="text-neutral-900 font-bold">{{ $product->nama_produk }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <!-- Kolom Kiri: Frame Foto Studio (7 Kolom) -->
        <div class="lg:col-span-7 bg-[#f8f7f4] border border-stone-200 p-6 md:p-10 flex items-center justify-center relative">
            @if($product->harga_diskon)
                <span class="absolute top-5 left-5 bg-white border border-amber-600 text-amber-700 text-[10px] font-extrabold uppercase px-3 py-1 rounded-full">
                    Penawaran Spesial
                </span>
            @endif
            <img src="{{ $product->gambar ?? 'https://placehold.co/600x700?text=MusicStore' }}"
                 alt="{{ $product->nama_produk }}"
                 class="w-full max-h-[540px] object-contain">
        </div>

        <!-- Kolom Kanan: Spesifikasi & Aksi Pembelian (5 Kolom) -->
        <div class="lg:col-span-5 space-y-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#6b4f3a]">
                    {{ $product->category->nama_kategori }}
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-neutral-900 mt-1.5 leading-snug">
                    {{ $product->nama_produk }}
                </h1>
            </div>

            <!-- Harga -->
            <div class="pb-6 border-b border-stone-200">
                @if($product->harga_diskon)
                    <div class="flex items-baseline gap-3">
                        <span class="text-2xl font-extrabold text-[#1b5e3a]">
                            Rp {{ number_format($product->harga_diskon, 0, ',', '.') }}
                        </span>
                        <span class="text-sm text-neutral-400 line-through">
                            Rp {{ number_format($product->harga_awal, 0, ',', '.') }}
                        </span>
                    </div>
                @else
                    <span class="text-2xl font-extrabold text-neutral-900">
                        Rp {{ number_format($product->harga_awal, 0, ',', '.') }}
                    </span>
                @endif
            </div>

            <!-- Deskripsi & Spesifikasi -->
            <div class="space-y-3 text-sm text-neutral-600 leading-relaxed">
                <h2 class="text-xs font-bold uppercase tracking-wider text-neutral-900">Deskripsi & Karakter Instrumen</h2>
                <p>{{ $product->deskripsi }}</p>
            </div>

            <!-- Status Stok -->
            <div class="bg-[#f8f7f4] border border-stone-200 px-4 py-3 flex justify-between items-center text-xs">
                <span class="text-neutral-500 font-medium">Ketersediaan Gudang</span>
                @if($product->stok > 0)
                    <span class="font-bold text-[#1b5e3a]">Tersedia ({{ $product->stok }} unit siap kirim)</span>
                @else
                    <span class="font-bold text-red-600">Stok Habis</span>
                @endif
            </div>

            <!-- Form Tambah ke Keranjang -->
            @if($product->stok > 0)
                @auth
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="pt-2 space-y-4">
                        @csrf
                        <div class="flex items-center gap-4">
                            <label class="text-xs font-bold uppercase tracking-wider text-neutral-700">Jumlah:</label>
                            <input type="number" name="jumlah_item" value="1" min="1" max="{{ $product->stok }}"
                                   class="w-20 bg-white border border-stone-300 px-3 py-2 text-center text-sm font-bold focus:outline-none focus:border-[#6b4f3a]">
                        </div>
                        <button type="submit"
                                class="w-full bg-[#6b4f3a] hover:bg-[#523b2a] text-white text-xs font-bold uppercase tracking-widest py-4 px-6 transition">
                            + Masukkan ke Keranjang
                        </button>
                    </form>
                @else
                    <div class="pt-2">
                        <a href="{{ route('login') }}"
                           class="block text-center w-full bg-neutral-900 hover:bg-[#6b4f3a] text-white text-xs font-bold uppercase tracking-widest py-4 px-6 transition">
                            Login Member untuk Membeli
                        </a>
                    </div>
                @endauth
            @endif
        </div>
    </div>
</div>
@endsection