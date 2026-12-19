@extends('layouts.app')
@section('title', 'Checkout & Konfirmasi Pembayaran — MusicStore')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="mb-8">
            <span class="text-xs font-bold tracking-[0.2em] uppercase text-[#6b4f3a]">Penyelesaian Transaksi</span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-neutral-900 mt-1">Checkout & Konfirmasi Pembayaran</h1>
        </div>

        @if (session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-600 text-red-700 p-4 text-xs">
                <p class="font-bold">Gagal Memproses Pembayaran</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-600 text-red-700 p-4 text-xs">
                <p class="font-bold mb-1">Periksa kembali isian formulir Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST"
            class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            @csrf

            <!-- Kolom Kiri (Form Pengiriman & Pembayaran) -->
            <div class="lg:col-span-2 bg-[#f8f7f4] border border-stone-200 p-6 md:p-8 space-y-8">
                <!-- Step 1 -->
                <div>
                    <div class="flex items-center gap-3 pb-3 border-b border-stone-300 mb-5">
                        <span
                            class="w-6 h-6 rounded bg-[#6b4f3a] text-white text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="font-bold text-base text-neutral-900">Informasi Pengiriman</h2>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1.5">Alamat Lengkap Tujuan</label>
                            <textarea name="alamat_kirim" rows="3" required
                                class="w-full bg-white border border-stone-300 px-3.5 py-2.5 text-sm text-neutral-900 focus:outline-none focus:border-[#6b4f3a]">{{ old('alamat_kirim', auth()->user()->alamat) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-neutral-700 mb-1.5">Provinsi</label>
                                <input type="text" name="provinsi"
                                    value="{{ old('provinsi', auth()->user()->provinsi) }}" required
                                    class="w-full bg-white border border-stone-300 px-3.5 py-2.5 text-sm text-neutral-900 focus:outline-none focus:border-[#6b4f3a]">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-neutral-700 mb-1.5">Jasa Pengiriman (Kurir)</label>
                                <select id="kurirSelect" name="kurir" onchange="hitungTotal()"
                                    class="w-full bg-white border border-stone-300 px-3.5 py-2.5 text-sm text-neutral-900 focus:outline-none focus:border-[#6b4f3a]">
                                    <option value="JNE Reguler" data-ongkir="25000">JNE Reguler (Rp 25.000)</option>
                                    <option value="J&T Express" data-ongkir="30000">J&T Express (Rp 30.000)</option>
                                    <option value="SiCepat Cargo" data-ongkir="45000">SiCepat Cargo (Rp 45.000)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div>
                    <div class="flex items-center gap-3 pb-3 border-b border-stone-300 mb-5">
                        <span
                            class="w-6 h-6 rounded bg-[#6b4f3a] text-white text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="font-bold text-base text-neutral-900">Metode Pembayaran & Promo</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1.5">Metode Pembayaran</label>
                            <select id="metodeSelect" name="metode_pembayaran" onchange="updateInstruksiBayar()"
                                class="w-full bg-white border border-stone-300 px-3.5 py-2.5 text-sm text-neutral-900 focus:outline-none focus:border-[#6b4f3a]">
                                <option value="Transfer Bank (BCA / Mandiri)">Transfer Bank (BCA / Mandiri)</option>
                                <option value="Virtual Account">Virtual Account (BCA / BNI / BRI)</option>
                                <option value="QRIS / E-Wallet">QRIS / E-Wallet (GoPay / OVO / DANA)</option>
                                <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1.5">Kode Promo (Opsional)</label>
                            <input type="text" id="promoInput" name="kode_promo" placeholder="Ketik: MUSIK10"
                                oninput="hitungTotal()"
                                class="w-full bg-white border border-stone-300 px-3.5 py-2.5 text-sm uppercase text-neutral-900 focus:outline-none focus:border-[#6b4f3a]">
                            <p class="text-[11px] text-neutral-500 mt-1">Gunakan <strong
                                    class="text-[#6b4f3a]">MUSIK10</strong> untuk diskon 10% (maks. Rp 500.000)</p>
                        </div>
                    </div>

                    <!-- Panel Instruksi Pembayaran Dinamis -->
                    <div id="panelInstruksi" class="mt-5 bg-white border border-stone-300 p-4 rounded-sm space-y-2 text-xs">
                        <div class="flex justify-between items-center border-b border-stone-200 pb-2">
                            <span class="font-bold uppercase tracking-wider text-[#6b4f3a]" id="judulInstruksi">Instruksi Transfer Bank</span>
                            <span class="font-mono font-bold text-neutral-900" id="nominalInstruksi">
                                Rp {{ number_format($subtotal + 25000, 0, ',', '.') }}
                            </span>
                        </div>
                        <div id="detailInstruksi" class="text-neutral-700 space-y-1 pt-1">
                            <p>• <strong>Bank BCA:</strong> <span class="font-mono font-bold text-neutral-900">8830-4910-22</span> a.n. PT MusicStore Indonesia</p>
                            <p>• <strong>Bank Mandiri:</strong> <span class="font-mono font-bold text-neutral-900">133-00-1928374-5</span> a.n. PT MusicStore Indonesia</p>
                            <p class="text-[11px] text-neutral-500 pt-1">Silakan lakukan transfer sesuai nominal di atas, lalu klik tombol <strong>Konfirmasi & Bayar Sekarang</strong> di bawah.</p>
                        </div>
                    </div>
                </div>

                <!-- Tombol Konfirmasi Hijau Klasik -->
                <button type="submit"
                    class="w-full bg-[#1b5e3a] hover:bg-[#14472c] text-white font-bold text-sm py-3.5 px-6 transition shadow-sm">
                    Konfirmasi & Bayar Sekarang
                </button>
            </div>

            <!-- Kolom Kanan (Ringkasan Pesanan) -->
            <div class="bg-[#f8f7f4] border border-stone-200 p-6 md:p-7">
                <h2 class="font-bold text-base text-neutral-900 pb-3 border-b border-stone-300 mb-4">Ringkasan Pesanan</h2>

                @php $subtotal = 0; @endphp
                <div class="space-y-4 pb-4 border-b border-stone-300">
                    @foreach ($carts as $item)
                        @php
                            $itemTotal = $item->product->harga_aktif * $item->jumlah_item;
                            $subtotal += $itemTotal;
                        @endphp
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->product->gambar ?? 'https://placehold.co/80x80?text=Item' }}"
                                    alt="{{ $item->product->nama_produk }}"
                                    class="w-11 h-11 object-cover bg-white border border-stone-200 p-0.5">
                                <span class="text-neutral-800 font-medium leading-snug">
                                    {{ $item->product->nama_produk }} <strong
                                        class="text-neutral-500">(x{{ $item->jumlah_item }})</strong>
                                </span>
                            </div>
                            <span class="font-semibold text-neutral-900 whitespace-nowrap">
                                Rp {{ number_format($itemTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="py-4 space-y-2.5 text-xs border-b border-stone-300">
                    <div class="flex justify-between text-neutral-600">
                        <span>Biaya Pengiriman</span>
                        <span id="ongkirText" class="font-medium text-neutral-900">Rp 25.000</span>
                    </div>
                    <div id="diskonRow" class="hidden justify-between text-[#1b5e3a] font-semibold">
                        <span>Diskon Promo (MUSIK10)</span>
                        <span id="diskonText">- Rp 0</span>
                    </div>
                    <div class="flex justify-between font-bold text-neutral-900 pt-1">
                        <span>Subtotal Produk</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="pt-4 flex justify-between items-center">
                    <span class="font-bold text-sm text-neutral-900">Total Pembayaran</span>
                    <span id="grandTotalText" class="font-extrabold text-lg text-neutral-900">
                        Rp {{ number_format($subtotal + 25000, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </form>
    </div>

    <script>
        const subtotalAwal = {{ $subtotal }};

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function hitungTotal() {
            const select = document.getElementById('kurirSelect');
            const ongkir = parseInt(select.options[select.selectedIndex].getAttribute('data-ongkir')) || 0;
            const promo = document.getElementById('promoInput').value.trim().toUpperCase();
            const diskon = (promo === 'MUSIK10') ? Math.min(Math.round(subtotalAwal * 0.10), 500000) : 0;
            const grandTotal = subtotalAwal - diskon + ongkir;

            document.getElementById('ongkirText').innerText = formatRupiah(ongkir);
            const diskonRow = document.getElementById('diskonRow');
            if (diskon > 0) {
                diskonRow.classList.remove('hidden');
                diskonRow.classList.add('flex');
                document.getElementById('diskonText').innerText = '- ' + formatRupiah(diskon);
            } else {
                diskonRow.classList.add('hidden');
                diskonRow.classList.remove('flex');
            }

            const totalFormatted = formatRupiah(grandTotal);
            document.getElementById('grandTotalText').innerText = totalFormatted;
            document.getElementById('nominalInstruksi').innerText = totalFormatted;
        }

        function updateInstruksiBayar() {
            const metode = document.getElementById('metodeSelect').value;
            const judul = document.getElementById('judulInstruksi');
            const detail = document.getElementById('detailInstruksi');

            if (metode.includes('Transfer Bank')) {
                judul.innerText = 'Instruksi Transfer Bank';
                detail.innerHTML = `
                    <p>• <strong>Bank BCA:</strong> <span class="font-mono font-bold text-neutral-900">8830-4910-22</span> a.n. PT MusicStore Indonesia</p>
                    <p>• <strong>Bank Mandiri:</strong> <span class="font-mono font-bold text-neutral-900">133-00-1928374-5</span> a.n. PT MusicStore Indonesia</p>
                    <p class="text-[11px] text-neutral-500 pt-1">Silakan lakukan transfer sesuai nominal di atas, lalu klik tombol <strong>Konfirmasi & Bayar Sekarang</strong> di bawah.</p>
                `;
            } else if (metode.includes('Virtual Account')) {
                judul.innerText = 'Nomor Virtual Account Otomatis';
                detail.innerHTML = `
                    <p>• <strong>Kode VA Pembayaran:</strong> <span class="font-mono font-bold text-base text-[#1b5e3a]">88019{{ auth()->id() }}002941</span></p>
                    <p class="text-[11px] text-neutral-500 pt-1">Dapat dibayarkan melalui m-Banking BCA, Mandiri, BNI, maupun BRI. Sistem akan otomatis memverifikasi tagihan Anda.</p>
                `;
            } else if (metode.includes('QRIS')) {
                judul.innerText = 'Pembayaran Instan QRIS / E-Wallet';
                detail.innerHTML = `
                    <p>• <strong>Merchant ID:</strong> <span class="font-mono font-bold text-neutral-900">ID1026008891244 (MUSICSTORE HQ)</span></p>
                    <p class="text-[11px] text-neutral-500 pt-1">Mendukung GoPay, OVO, DANA, ShopeePay, dan seluruh aplikasi mobile banking berlogo QRIS.</p>
                `;
            } else {
                judul.innerText = 'Cash On Delivery (Bayar di Tempat)';
                detail.innerHTML = `
                    <p>• Siapkan uang tunai sesuai nominal tagihan saat kurir mengantarkan instrumen ke alamat tujuan Anda.</p>
                    <p class="text-[11px] text-neutral-500 pt-1">Wajib menyertakan video unboxing saat paket diterima untuk klaim garansi pengiriman.</p>
                `;
            }
        }
    </script>
@endsection