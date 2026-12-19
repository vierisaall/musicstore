<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Payment;
use App\Models\PaymentItem;
use App\Models\Product;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        $subtotal = $carts->sum(fn($item) => $item->product->harga_aktif * $item->jumlah_item);
        return view('store.cart', compact('carts', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('jumlah_item', 1));

        if ($product->stok < $qty) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart = Cart::where('user_id', Auth::id())->where('product_id', $product->id)->first();
        if ($cart) {
            $cart->increment('jumlah_item', $qty);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'jumlah_item' => $qty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Alat musik ditambahkan ke keranjang!');
    }

    public function update(Request $request, Cart $cart)
    {
        abort_if($cart->user_id !== Auth::id(), 403);
        $qty = max(1, (int) $request->jumlah_item);

        if ($cart->product->stok < $qty) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $cart->update(['jumlah_item' => $qty]);
        return back()->with('success', 'Jumlah item diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        abort_if($cart->user_id !== Auth::id(), 403);
        $cart->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkoutForm()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = $carts->sum(fn($item) => $item->product->harga_aktif * $item->jumlah_item);
        return view('store.checkout', compact('carts', 'subtotal'));
    }

    public function processCheckout(Request $request)
    {
        $data = $request->validate([
            'alamat_kirim' => 'required|string',
            'provinsi' => 'required|string',
            'kurir' => 'required|string',
            'metode_pembayaran' => 'required|string',
            'kode_promo' => 'nullable|string',
        ]);

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = $carts->sum(fn($item) => $item->product->harga_aktif * $item->jumlah_item);

        // Hitung Ongkir berdasarkan Kurir
        $ongkirMap = ['JNE Reguler' => 25000, 'J&T Express' => 30000, 'SiCepat Cargo' => 45000];
        $biayaPengiriman = $ongkirMap[$data['kurir']] ?? 25000;

        // Kode Promo MUSIK10 (Diskon 10% maksimal Rp 500.000)
        $diskonPesanan = 0;
        if (strtoupper(trim($data['kode_promo'] ?? '')) === 'MUSIK10') {
            $diskonPesanan = min($subtotal * 0.10, 500000);
        }

        $totalPembayaran = max(0, $subtotal - $diskonPesanan + $biayaPengiriman);

        $payment = DB::transaction(function () use ($data, $carts, $subtotal, $diskonPesanan, $biayaPengiriman, $totalPembayaran) {
            $payment = Payment::create([
                'user_id' => Auth::id(),
                'kode_transaksi' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'subtotal' => $subtotal,
                'diskon_pesanan' => $diskonPesanan,
                'biaya_pengiriman' => $biayaPengiriman,
                'total_pembayaran' => $totalPembayaran,
                'kode_promo' => $diskonPesanan > 0 ? 'MUSIK10' : null,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status_pembayaran' => 'Lunas',
            ]);

            foreach ($carts as $item) {
                PaymentItem::create([
                    'payment_id' => $payment->id,
                    'product_id' => $item->product_id,
                    'jumlah_item' => $item->jumlah_item,
                    'harga_satuan' => $item->product->harga_aktif,
                ]);

                $product = $item->product;
                $newStok = max(0, $product->stok - $item->jumlah_item);
                $product->update([
                    'stok' => $newStok,
                    'status_stok' => $newStok > 0 ? 'Tersedia' : 'Habis',
                ]);
            }

            Shipment::create([
                'payment_id' => $payment->id,
                'alamat_kirim' => $data['alamat_kirim'],
                'negara_wilayah' => 'Indonesia',
                'provinsi' => $data['provinsi'],
                'kurir' => $data['kurir'],
                'status_kirim' => 'Diproses',
            ]);

            Cart::where('user_id', Auth::id())->delete();
            return $payment;
        });

        return redirect()->route('orders.invoice', $payment->id)->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function orders()
    {
        $payments = Payment::with(['items.product', 'shipment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('store.orders', compact('payments'));
    }

    public function invoice(Payment $payment)
    {
        abort_if($payment->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);
        $payment->load(['user', 'items.product', 'shipment']);
        return view('store.invoice', compact('payment'));
    }
}