@extends('layouts.app')
@section('title', 'Keranjang Belanja — MusicStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="mb-8">
        <span class="text-xs font-bold tracking-[0.2em] uppercase text-[#6b4f3a]">Tas Belanja Anda</span>
        <h1 class="text-2xl md:text-3xl font-extrabold text-neutral-900 mt-1">Keranjang Belanja</h1>
    </div>

    @if($carts->isEmpty())
        <div class="bg-[#f8f7f4] border border-stone-200 p-14 text-center">
            <p class="text-sm text-neutral-600 mb-5">Keranjang belanja Anda masih kosong.</p>
            <a href="{{ route('home') }}" class="inline-block bg-neutral-900 text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full hover:bg-[#6b4f3a] transition">
                Jelajahi Katalog Instrumen
            </a>
        </div>
    @else
        <div class="bg-[#f8f7f4] border border-stone-200 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-300 text-[11px] font-bold uppercase tracking-wider text-neutral-500">
                        <th class="py-4 px-6">Produk Instrumen</th>
                        <th class="py-4 px-6">Harga Satuan</th>
                        <th class="py-4 px-6">Jumlah</th>
                        <th class="py-4 px-6">Subtotal</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 text-sm">
                    @php $grandTotal = 0; @endphp
                    @foreach($carts as $item)
                        @php
                            $harga = $item->product->harga_aktif;
                            $subtotal = $harga * $item->jumlah_item;
                            $grandTotal += $subtotal;
                        @endphp
                        <tr class="hover:bg-white/60 transition">
                            <td class="py-5 px-6">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $item->product->gambar ?? 'https://placehold.co/100x100?text=MusicStore' }}"
                                         alt="{{ $item->product->nama_produk }}"
                                         class="w-16 h-16 object-cover bg-white border border-stone-200 p-1">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#6b4f3a]">
                                            {{ $item->product->category->nama_kategori }}
                                        </span>
                                        <a href="{{ route('products.show', $item->product) }}" class="block font-bold text-neutral-900 hover:text-[#6b4f3a]">
                                            {{ $item->product->nama_produk }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 px-6 text-neutral-700">
                                Rp {{ number_format($harga, 0, ',', '.') }}
                            </td>
                            <td class="py-5 px-6">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="jumlah_item" value="{{ $item->jumlah_item }}" min="1" max="{{ $item->product->stok }}"
                                           class="w-16 bg-white border border-stone-300 px-2.5 py-1.5 text-center text-xs font-semibold focus:outline-none focus:border-[#6b4f3a]">
                                    <button type="submit" class="bg-stone-200 hover:bg-neutral-900 hover:text-white text-neutral-800 text-xs font-semibold px-3 py-1.5 transition">
                                        Ubah
                                    </button>
                                </form>
                            </td>
                            <td class="py-5 px-6 font-bold text-neutral-900">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </td>
                            <td class="py-5 px-6 text-right">
                                <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Bar Bawah Keranjang -->
            <div class="bg-white border-t border-stone-200 px-6 py-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="{{ route('home') }}" class="text-xs font-bold uppercase tracking-wider text-neutral-500 hover:text-black">
                    ← Lanjut Pilih Instrumen
                </a>
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <div class="text-right">
                        <span class="text-xs text-neutral-500 block">Total Sementara</span>
                        <span class="text-xl font-extrabold text-neutral-900">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
       <a href="{{ route('checkout.form') }}"
   class="bg-[#6b4f3a] hover:bg-[#523b2a] text-white text-xs font-bold uppercase tracking-wider px-7 py-3.5 rounded-full transition">
    Lanjut ke Checkout →
</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection