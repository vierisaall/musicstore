@extends('layouts.app')
@section('title', 'Dashboard Admin — MusicStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12 space-y-10">
    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-stone-200 pb-6">
        <div>
            <span class="text-xs font-bold tracking-[0.2em] uppercase text-[#6b4f3a]">Panel Manajemen Boutique</span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-neutral-900 mt-1">Dashboard Admin</h1>
        </div>
        <a href="{{ route('home') }}" class="text-xs font-bold uppercase tracking-wider text-neutral-600 hover:text-black">
            Lihat Etalase Toko →
        </a>
    </div>

    @if(session('success'))
        <div class="bg-[#1b5e3a]/10 border-l-4 border-[#1b5e3a] text-[#1b5e3a] p-4 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-600 text-red-700 p-4 text-xs">
            <p class="font-bold mb-1">Terjadi kesalahan input:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Grid Atas: Tambah Kategori & Tambah Produk -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Kelola Kategori (4 Kolom) -->
        <div class="lg:col-span-4 bg-[#f8f7f4] border border-stone-200 p-6 space-y-5">
            <h2 class="font-bold text-base text-neutral-900 pb-3 border-b border-stone-300">Kategori Instrumen</h2>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="nama_kategori" placeholder="Nama kategori baru..." required
                       class="flex-1 bg-white border border-stone-300 px-3 py-2 text-xs focus:outline-none focus:border-[#6b4f3a]">
                <button type="submit" class="bg-[#6b4f3a] hover:bg-[#523b2a] text-white text-xs font-bold px-4 py-2 transition cursor-pointer">
                    Tambah
                </button>
            </form>

            <ul class="divide-y divide-stone-200 text-xs">
                @foreach($categories as $cat)
                    <li class="py-2.5 flex justify-between items-center">
                        <span class="font-semibold text-neutral-800">{{ $cat->nama_kategori }}</span>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline font-medium cursor-pointer">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Form Tambah Produk Baru (8 Kolom) -->
        <div class="lg:col-span-8 bg-[#f8f7f4] border border-stone-200 p-6 space-y-5">
            <h2 class="font-bold text-base text-neutral-900 pb-3 border-b border-stone-300">Tambah Produk Alat Musik</h2>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Nama Produk</label>
                    <input type="text" name="nama_produk" required placeholder="Contoh: Cort KX507MS Multi-Scale"
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Harga Normal (Rp)</label>
                    <input type="number" name="harga_awal" required placeholder="8500000"
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Harga Diskon (Opsional)</label>
                    <input type="number" name="harga_diskon" placeholder="Kosongkan jika tidak diskon"
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Stok Unit</label>
                    <input type="number" name="stok" value="10" required
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">URL Gambar Produk</label>
                    <input type="text" name="gambar" placeholder="https://images.unsplash.com/..."
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-neutral-700 mb-1">Atau Upload File Foto Lokal (JPG/PNG/WEBP, Maks 2MB)</label>
                    <input type="file" name="gambar_file" accept="image/*"
                           class="w-full bg-white border border-stone-300 px-3 py-1.5 text-neutral-600 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-neutral-700 mb-1">Deskripsi & Spesifikasi</label>
                    <textarea name="deskripsi" rows="2" required placeholder="Tulis spesifikasi singkat alat musik..."
                              class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]"></textarea>
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="bg-[#1b5e3a] hover:bg-[#14472c] text-white font-bold uppercase tracking-wider px-6 py-3 transition cursor-pointer">
                        + Simpan Produk ke Katalog
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Produk Inventaris -->
    <div class="bg-[#f8f7f4] border border-stone-200 overflow-x-auto">
        <div class="px-6 py-4 border-b border-stone-300 flex justify-between items-center">
            <h2 class="font-bold text-base text-neutral-900">Inventaris Katalog Produk ({{ $products->count() }} Item)</h2>
            <span class="text-[11px] text-neutral-500">Klik <strong>Edit / Ganti Foto</strong> untuk memperbarui gambar atau detail produk</span>
        </div>
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-stone-300 text-neutral-500 uppercase tracking-wider">
                    <th class="py-3.5 px-6">Foto & Nama Produk</th>
                    <th class="py-3.5 px-6">Kategori</th>
                    <th class="py-3.5 px-6">Harga Aktif</th>
                    <th class="py-3.5 px-6">Stok</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($products as $prod)
                    <tr class="hover:bg-white/70 transition">
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $prod->gambar ?? 'https://placehold.co/80x100?text=No+Img' }}"
                                     alt="{{ $prod->nama_produk }}"
                                     class="w-11 h-14 object-cover bg-white border border-stone-300 p-0.5 shrink-0">
                                <div>
                                    <span class="font-bold text-neutral-900 block">{{ $prod->nama_produk }}</span>
                                    <span class="text-[10px] text-neutral-400 line-clamp-1 max-w-xs">{{ $prod->gambar }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-neutral-600">{{ $prod->category->nama_kategori }}</td>
                        <td class="py-3.5 px-6 font-semibold">Rp {{ number_format($prod->harga_aktif, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-6">
                            <span class="font-bold {{ $prod->stok > 0 ? 'text-[#1b5e3a]' : 'text-red-600' }}">
                                {{ $prod->stok }} unit
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <button type="button"
                                        onclick='bukaModalEdit(@json($prod))'
                                        class="bg-[#6b4f3a] hover:bg-[#523b2a] text-white font-bold px-3 py-1.5 rounded text-[11px] transition cursor-pointer">
                                    Edit / Ganti Foto
                                </button>

                                <form action="{{ route('admin.products.destroy', $prod) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- =====================================================================
     MODAL EDIT PRODUK & GANTI FOTO
====================================================================== -->
<div id="editProductModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-[#f8f7f4] border border-stone-300 w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-xl">
        <div class="px-6 py-4 bg-white border-b border-stone-200 flex justify-between items-center sticky top-0 z-10">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#6b4f3a]">Editor Inventaris</span>
                <h3 class="font-extrabold text-base text-neutral-900">Edit Produk &amp; Foto Instrumen</h3>
            </div>
            <button type="button" onclick="tutupModalEdit()" class="text-neutral-400 hover:text-neutral-900 text-lg font-bold px-2 cursor-pointer">
                ✕
            </button>
        </div>

        <form id="editProductForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-5 text-xs">
            @csrf
            @method('PUT')

            <!-- Pratinjau Foto Langsung (Live Preview) -->
            <div class="bg-white border border-stone-200 p-4 flex flex-col sm:flex-row items-center gap-5">
                <div class="w-24 h-28 bg-[#f8f7f4] border border-stone-300 p-1 shrink-0 overflow-hidden">
                    <img id="editPreviewImg" src="" alt="Preview Foto" class="w-full h-full object-cover">
                </div>
                <div class="flex-1 space-y-3 w-full">
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">Ganti via URL Gambar Baru</label>
                        <input type="text" id="editGambarUrl" name="gambar" oninput="updatePreviewDariUrl(this.value)"
                               placeholder="https://images.unsplash.com/..."
                               class="w-full bg-[#f8f7f4] border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                    </div>
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">Atau Upload File Foto Baru (JPG/PNG/WEBP)</label>
                        <input type="file" id="editGambarFile" name="gambar_file" accept="image/*" onchange="updatePreviewDariFile(this)"
                               class="w-full bg-[#f8f7f4] border border-stone-300 px-3 py-1.5 text-neutral-600">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Nama Produk</label>
                    <input type="text" id="editNamaProduk" name="nama_produk" required
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Kategori</label>
                    <select id="editCategoryId" name="category_id" required
                            class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Harga Normal (Rp)</label>
                    <input type="number" id="editHargaAwal" name="harga_awal" required
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Harga Diskon (Opsional)</label>
                    <input type="number" id="editHargaDiskon" name="harga_diskon"
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-neutral-700 mb-1">Stok Unit</label>
                    <input type="number" id="editStok" name="stok" required
                           class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-neutral-700 mb-1">Deskripsi &amp; Spesifikasi</label>
                    <textarea id="editDeskripsi" name="deskripsi" rows="3" required
                              class="w-full bg-white border border-stone-300 px-3 py-2 focus:outline-none focus:border-[#6b4f3a]"></textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-stone-200 flex justify-end gap-3">
                <button type="button" onclick="tutupModalEdit()"
                        class="bg-white border border-stone-300 hover:bg-stone-100 text-neutral-700 font-bold uppercase tracking-wider px-5 py-2.5 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="bg-[#1b5e3a] hover:bg-[#14472c] text-white font-bold uppercase tracking-wider px-6 py-2.5 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalEdit(product) {
        const modal = document.getElementById('editProductModal');
        const form = document.getElementById('editProductForm');

        form.action = '/admin/produk/' + product.id;
        document.getElementById('editNamaProduk').value = product.nama_produk;
        document.getElementById('editCategoryId').value = product.category_id;
        document.getElementById('editHargaAwal').value = product.harga_awal;
        document.getElementById('editHargaDiskon').value = product.harga_diskon ?? '';
        document.getElementById('editStok').value = product.stok;
        document.getElementById('editDeskripsi').value = product.deskripsi;
        document.getElementById('editGambarUrl').value = product.gambar ?? '';
        document.getElementById('editGambarFile').value = '';
        document.getElementById('editPreviewImg').src = product.gambar || 'https://placehold.co/120x150?text=No+Img';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalEdit() {
        const modal = document.getElementById('editProductModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function updatePreviewDariUrl(url) {
        if (url.trim() !== '') {
            document.getElementById('editPreviewImg').src = url.trim();
        }
    }

    function updatePreviewDariFile(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('editPreviewImg').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection