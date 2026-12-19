@extends('layouts.app')
@section('title', 'Pesanan Saya — MusicStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="mb-8">
        <span class="text-xs font-bold tracking-[0.2em] uppercase text-[#6b4f3a]">Riwayat Transaksi</span>
        <h1 class="text-2xl md:text-3xl font-extrabold text-neutral-900 mt-1">Pesanan Saya</h1>
    </div>

    @if($payments->isEmpty())
        <div class="bg-[#f8f7f4] border border-stone-200 p-14 text-center">
            <p class="text-sm text-neutral-600 mb-5">Anda belum memiliki riwayat transaksi pembelian.</p>
            <a href="{{ route('home') }}" class="inline-block bg-neutral-900 text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full hover:bg-[#6b4f3a] transition">
                Mulai Belanja Instrumen
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($payments as $order)
                <div class="bg-[#f8f7f4] border border-stone-200 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-sm text-neutral-900">{{ $order->kode_transaksi }}</span>
                            <span class="bg-[#1b5e3a]/15 text-[#1b5e3a] text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full">
                                {{ $order->status_pembayaran }}
                            </span>
                            @if($order->shipment)
                                <span class="bg-stone-200 text-neutral-700 text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full">
                                    {{ $order->shipment->status_kirim }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-neutral-500">
                            Tanggal: {{ $order->created_at->format('d M Y, H:i') }} • Metode: {{ $order->metode_pembayaran }}
                        </p>
                    </div>

                    <div class="flex items-center gap-6 w-full md:w-auto justify-between md:justify-end">
                        <div class="md:text-right">
                            <span class="text-[11px] text-neutral-500 block">Total Pembayaran</span>
                            <span class="font-extrabold text-base text-neutral-900">
                                Rp {{ number_format($order->total_pembayaran, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('orders.invoice', $order) }}"
                           class="bg-[#6b4f3a] hover:bg-[#523b2a] text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition">
                            Lihat Nota →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection