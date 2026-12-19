@extends('layouts.app')
@section('title', 'Nota Pembayaran ' . $payment->kode_transaksi . ' — MusicStore')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12">
    @if(session('success'))
        <div class="mb-6 bg-[#1b5e3a]/10 border-l-4 border-[#1b5e3a] text-[#1b5e3a] p-4 text-xs font-semibold print:hidden">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-[#f8f7f4] border border-stone-300 p-8 md:p-10 shadow-sm">
        <!-- Header Nota -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-stone-300 gap-4">
            <div>
                <span class="font-serif italic font-black text-2xl text-neutral-900">MusicStore</span>
                <p class="text-[11px] text-neutral-500 mt-0.5">Official Instrument Boutique • Garansi Resmi Indonesia</p>
            </div>
            <div class="sm:text-right">
                <span class="inline-block bg-[#1b5e3a] text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                    {{ $payment->status_pembayaran }}
                </span>
                <p class="font-mono text-sm font-bold text-neutral-900 mt-1.5">{{ $payment->kode_transaksi }}</p>
                <p class="text-[11px] text-neutral-500">{{ $payment->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

        <!-- Info Penerima & Pengiriman -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-stone-300 text-xs">
            <div>
                <p class="font-bold uppercase tracking-wider text-[#6b4f3a] mb-1.5">Ditagihkan Kepada</p>
                <p class="font-bold text-neutral-900 text-sm">{{ $payment->user->name }} {{ $payment->user->nama_belakang }}</p>
                <p class="text-neutral-600 mt-1">{{ $payment->shipment->alamat_kirim ?? $payment->user->alamat }}</p>
                <p class="text-neutral-600">{{ $payment->shipment->provinsi ?? $payment->user->provinsi }}</p>
            </div>
            <div class="sm:text-right">
                <p class="font-bold uppercase tracking-wider text-[#6b4f3a] mb-1.5">Metode & Pengiriman</p>
                <p class="text-neutral-800 font-semibold">{{ $payment->metode_pembayaran }}</p>
                @if($payment->shipment)
                    <p class="text-neutral-600 mt-1">Kurir: <span class="font-semibold text-neutral-800">{{ $payment->shipment->kurir }}</span></p>
                    <p class="text-neutral-600">Status: <span class="font-bold text-neutral-900">{{ $payment->shipment->status_kirim }}</span></p>
                @endif
            </div>
        </div>

        <!-- Daftar Item -->
        <div class="py-6 border-b border-stone-300">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-neutral-400 uppercase tracking-wider border-b border-stone-200">
                        <th class="pb-3">Instrumen</th>
                        <th class="pb-3 text-center">Qty</th>
                        <th class="pb-3 text-right">Harga</th>
                        <th class="pb-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach($payment->items as $item)
                        <tr>
                            <td class="py-3.5 font-bold text-neutral-900">{{ $item->product->nama_produk ?? 'Produk Instrumen' }}</td>
                            <td class="py-3.5 text-center text-neutral-600">{{ $item->jumlah_item }}</td>
                            <td class="py-3.5 text-right text-neutral-600">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="py-3.5 text-right font-semibold text-neutral-900">
                                Rp {{ number_format($item->harga_satuan * $item->jumlah_item, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Ringkasan Total -->
        <div class="pt-6 space-y-2 text-xs">
            <div class="flex justify-between text-neutral-600">
                <span>Subtotal Produk</span>
                <span>Rp {{ number_format($payment->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($payment->shipment)
                <div class="flex justify-between text-neutral-600">
                    <span>Biaya Pengiriman ({{ $payment->shipment->kurir }})</span>
                    <span>Rp {{ number_format($payment->biaya_pengiriman, 0, ',', '.') }}</span>
                </div>
            @endif
            @if($payment->diskon_pesanan > 0)
                <div class="flex justify-between text-[#1b5e3a] font-semibold">
                    <span>Diskon Promo ({{ $payment->kode_promo }})</span>
                    <span>- Rp {{ number_format($payment->diskon_pesanan, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between items-center pt-3 border-t border-stone-300 text-base font-extrabold text-neutral-900">
                <span>Total Dibayarkan</span>
                <span>Rp {{ number_format($payment->total_pembayaran, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Tombol Navigasi Bawah -->
    <div class="mt-6 flex justify-between items-center print:hidden">
        <a href="{{ route('orders.index') }}" class="text-xs font-bold uppercase tracking-wider text-neutral-500 hover:text-black">
            ← Ke Riwayat Pesanan
        </a>
        <button onclick="window.print()"
                class="bg-neutral-900 hover:bg-[#6b4f3a] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full transition">
            Cetak Nota (PDF)
        </button>
    </div>
</div>
@endsection