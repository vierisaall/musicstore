<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KatalogAlatMusikSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriList = [
            'Gitar Akustik & Klasik',
            'Piano & Keyboard',
            'Amplifier & Efek',
            'Drum & Perkusi',
        ];

        $catModels = [];
        foreach ($kategoriList as $catName) {
            $catModels[$catName] = Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['nama_kategori' => $catName]
            );
        }

        $produkBaru = [
            // ================= 1. GITAR AKUSTIK & KLASIK (4 Seri Baru) =================
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Yamaha FG800 Folk Solid Spruce Acoustic',
                'harga_awal' => 3250000,
                'harga_diskon' => 2890000,
                'stok' => 15,
                'gambar' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gitar akustik dreadnought solid spruce top dengan scalloped bracing yang menghasilkan resonansi bass hangat dan proyeksi lantang.',
            ],
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Taylor GS Mini Mahogany Travel Acoustic',
                'harga_awal' => 11500000,
                'harga_diskon' => 10450000,
                'stok' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1525201548942-d8732f6617a0?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gitar akustik ringkas berbahan kayu mahoni tropis dengan suara penuh untuk kebutuhan rekaman studio maupun perjalanan.',
            ],
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Cort AD810 OP Open Pore Dreadnought',
                'harga_awal' => 1850000,
                'harga_diskon' => 1590000,
                'stok' => 20,
                'gambar' => 'https://images.unsplash.com/photo-1556449895-a33c9dba33dd?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gitar akustik favorit pemula hingga menengah dengan finishing open pore yang ringan dan nyaman dimainkan berjam-jam.',
            ],
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Fender CD-60S All-Mahogany Dreadnought',
                'harga_awal' => 3800000,
                'harga_diskon' => 3450000,
                'stok' => 10,
                'gambar' => 'https://images.unsplash.com/photo-1541689592655-f5f52825a3b8?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Konstruksi kayu mahoni solid dengan fingerboard walnut bertepi halus untuk kenyamanan bermain akor maupun fingerstyle.',
            ],

            // ================= 2. PIANO & KEYBOARD (4 Seri Baru) =================
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Yamaha PSR-SX700 Arranger Workstation',
                'harga_awal' => 16500000,
                'harga_diskon' => 15200000,
                'stok' => 7,
                'gambar' => 'https://images.unsplash.com/photo-1552422535-c45813c61732?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Keyboard arranger 61-tuts dengan layar sentuh berwarna, joystick controller, dan ribuan suara instrumen realistis.',
            ],
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Roland FP-30X Digital Piano 88-Key',
                'harga_awal' => 12800000,
                'harga_diskon' => 11750000,
                'stok' => 8,
                'gambar' => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Piano digital portabel 88-tuts PHA-4 Standard dengan mesin suara SuperNATURAL Piano dan konektivitas Bluetooth.',
            ],
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Casio CT-S300 Casiotone Portable Keyboard',
                'harga_awal' => 2650000,
                'harga_diskon' => 2350000,
                'stok' => 18,
                'gambar' => 'https://images.unsplash.com/photo-1513883049090-d0b7439799bf?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Keyboard portabel 61-tuts touch-sensitive dengan pegangan bawaan, mode Dance Music, dan koneksi USB MIDI.',
            ],
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Arturia KeyLab Essential 61 mk3 MIDI',
                'harga_awal' => 4500000,
                'harga_diskon' => 4100000,
                'stok' => 12,
                'gambar' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'MIDI controller modern untuk produksi musik dengan integrasi DAW penuh, 8 pad RGB, fader, dan paket Analog Lab.',
            ],

            // ================= 3. AMPLIFIER & EFEK (4 Seri Baru) =================
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Boss Katana-50 MkII Guitar Combo Amp',
                'harga_awal' => 4950000,
                'harga_diskon' => 4490000,
                'stok' => 11,
                'gambar' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Ampli kombo 50-watt dengan 5 karakter amp, 60+ efek Boss bawaan, serta fitur Power Control untuk latihan kamar maupun panggung.',
            ],
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Marshall MG30GFX Gold 30W Guitar Combo',
                'harga_awal' => 3750000,
                'harga_diskon' => 3390000,
                'stok' => 14,
                'gambar' => 'https://images.unsplash.com/photo-1520166012956-add9ba0835cb?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Ampli gitar panel emas klasik dengan 4 channel (Clean, Crunch, OD1, OD2) dan efek digital reverb serta delay.',
            ],
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Line 6 HX Stomp Multi-Effects Processor',
                'harga_awal' => 10900000,
                'harga_diskon' => 9850000,
                'stok' => 5,
                'gambar' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Prosesor multi-efek seukuran pedalboard dengan teknologi HX Modeling dari Helix dan dukungan Impulse Response.',
            ],
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Boss DS-1 Distortion Stompbox Pedal',
                'harga_awal' => 1150000,
                'harga_diskon' => 980000,
                'stok' => 25,
                'gambar' => 'https://images.unsplash.com/photo-1563330232-57114bb0823c?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Pedal distorsi legendaris sejak 1978 dengan karakter serangan tajam dan sustain panjang untuk rock hingga metal.',
            ],

            // ================= 4. DRUM & PERKUSI (4 Seri Baru) =================
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Yamaha Rydeen 5-Piece Acoustic Drum Set',
                'harga_awal' => 9800000,
                'harga_diskon' => 8900000,
                'stok' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Set drum akustik 6-ply poplar lengkap dengan hardware seri HW680W yang kokoh untuk studio latihan maupun panggung.',
            ],
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Pearl Roadshow 5-Piece Complete Drum Kit',
                'harga_awal' => 8950000,
                'harga_diskon' => 8150000,
                'stok' => 8,
                'gambar' => 'https://images.unsplash.com/photo-1543443258-92b04ad5ec6b?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Paket drum akustik lengkap siap main termasuk simbal, stand double-braced, pedal bass, kursi drum, dan stik.',
            ],
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Alesis Nitro Max Mesh Electronic Drum Kit',
                'harga_awal' => 7400000,
                'harga_diskon' => 6650000,
                'stok' => 10,
                'gambar' => 'https://images.unsplash.com/photo-1524230659092-07f99a75c013?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Kit drum elektrik mesh 8-piece dengan snare dual-zone 10 inci, 440 suara BFD klasik, dan integrasi Bluetooth.',
            ],
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Zildjian Planet Z Complete Brass Cymbal Pack',
                'harga_awal' => 4200000,
                'harga_diskon' => 3790000,
                'stok' => 13,
                'gambar' => 'https://images.unsplash.com/photo-1571327073757-71d13c24de30?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Paket simbal kuningan (14" Hi-Hat, 16" Crash, 20" Ride) dengan karakter suara cerah dan fokus untuk berbagai genre.',
            ],
        ];

        foreach ($produkBaru as $item) {
            Product::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                [
                    'category_id' => $catModels[$item['category']]->id,
                    'harga_awal' => $item['harga_awal'],
                    'harga_diskon' => $item['harga_diskon'],
                    'stok' => $item['stok'],
                    'gambar' => $item['gambar'],
                    'deskripsi' => $item['deskripsi'],
                ]
            );
        }
    }
}