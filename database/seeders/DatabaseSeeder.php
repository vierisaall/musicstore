<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::updateOrCreate(
            ['email' => 'mvierisaldiraa@gmail.com'],
            [
                'name' => 'M. Vieris',
                'nama_belakang' => 'Aldira',
                'password' => Hash::make('Aldira0101'),
                'role' => 'admin',
                'alamat' => 'Studio MusicStore HQ, Cibinong',
                'provinsi' => 'Jawa Barat',
            ]
        );

        // 2. 7 Kategori Lengkap Instrumen & Perlengkapan Studio
        $categories = [
            'Gitar Elektrik',
            'Gitar Akustik & Klasik',
            'Piano & Keyboard',
            'Bass Elektrik',
            'Drum & Perkusi',
            'Biola & Saxophone',
            'Amplifier & Efek',
        ];

        $catModels = [];
        foreach ($categories as $catName) {
            $catModels[$catName] = Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['nama_kategori' => $catName]
            );
        }

        // 3. 35 Produk (Minimal 5 Seri Unik per Kategori dengan Foto Akurat)
        $products = [
            // ================= 1. GITAR ELEKTRIK (5 Seri) =================
            [
                'category' => 'Gitar Elektrik',
                'nama_produk' => 'Cort KX507MS Multi-Scale 7-String',
                'harga_awal' => 9450000,
                'harga_diskon' => 8790000,
                'stok' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1550291652-6ea9114a47b1?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gitar elektrik 7-senar multi-scale dengan top Poplar Burl, pickup Fishman Fluence Modern Humbucker, dan fretboard Macassar Ebony.',
            ],
            [
                'category' => 'Gitar Elektrik',
                'nama_produk' => 'Fender Player Stratocaster Tobacco Sunburst',
                'harga_awal' => 13500000,
                'harga_diskon' => null,
                'stok' => 5,
                'gambar' => 'https://images.unsplash.com/photo-1564186763535-ebb21ef5277f?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Bodi Alder klasik finishing Tobacco Sunburst dengan tiga pickup Alnico 5 Single-Coil untuk artikulasi nada jernih dan hangat.',
            ],
            [
                'category' => 'Gitar Elektrik',
                'nama_produk' => 'Gibson Les Paul Standard 60s Heritage Cherry',
                'harga_awal' => 34900000,
                'harga_diskon' => 32500000,
                'stok' => 3,
                'gambar' => 'https://images.unsplash.com/photo-1516924962500-2b4b3b99ea02?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Bodi Mahogany solid dengan top AA Figured Maple dan pickup Burstbucker 61R/61T untuk sustain klasik berkarakter tebal.',
            ],
            [
                'category' => 'Gitar Elektrik',
                'nama_produk' => 'Fender Vintera II 50s Telecaster Butterscotch',
                'harga_awal' => 17800000,
                'harga_diskon' => null,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1525201548942-d8732f6617a0?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Desain Telecaster era 1950-an dengan bodi kayu Ash, neck Maple profil U, dan karakter twang klasik yang ikonik.',
            ],
            [
                'category' => 'Gitar Elektrik',
                'nama_produk' => 'Gretsch G5420T Electromatic Classic Hollow Body',
                'harga_awal' => 15400000,
                'harga_diskon' => 14200000,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gitar hollow-body vintage dengan vibrato Bigsby B60 dan pickup Black Top Filter’Tron untuk nuansa jazz dan blues.',
            ],

            // ================= 2. GITAR AKUSTIK & KLASIK (5 Seri) =================
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Taylor 214ce Rosewood Acoustic-Electric',
                'harga_awal' => 18900000,
                'harga_diskon' => 17500000,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Grand Auditorium dengan solid Sitka Spruce top, back & sides Indian Rosewood, serta sistem preamp Expression System 2.',
            ],
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Cordoba C7 CD Classical Nylon Guitar',
                'harga_awal' => 7950000,
                'harga_diskon' => null,
                'stok' => 7,
                'gambar' => 'https://images.unsplash.com/photo-1541689592655-f5f52825a3b8?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gitar klasik senar nilon tradisional Spanyol buatan tangan dengan top Solid Canadian Cedar dan Spanish fan bracing.',
            ],
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Martin D-18 Standard Dreadnought Mahogany',
                'harga_awal' => 38500000,
                'harga_diskon' => 36000000,
                'stok' => 2,
                'gambar' => 'https://images.unsplash.com/photo-1556449895-a33c9dba33dd?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Dreadnought legendaris dengan kombinasi kayu Sitka Spruce dan Genuine Mahogany untuk proyeksi akustik penuh.',
            ],
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Cort Gold-A6 Natural Glossy Acoustic',
                'harga_awal' => 8200000,
                'harga_diskon' => null,
                'stok' => 9,
                'gambar' => 'https://images.unsplash.com/photo-1549298240-0d8e60513026?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Top Torrefied Solid Sitka Spruce yang menghasilkan resonansi matang layaknya gitar akustik boutique puluhan tahun.',
            ],
            [
                'category' => 'Gitar Akustik & Klasik',
                'nama_produk' => 'Yamaha FGX830C Solid Top Cutaway Acoustic',
                'harga_awal' => 6850000,
                'harga_diskon' => 6290000,
                'stok' => 8,
                'gambar' => 'https://images.unsplash.com/photo-1525201548942-d8732f6617a0?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gitar akustik-elektrik dengan bodi Rosewood, scalloped bracing, dan sistem pickup System66 untuk performa panggung.',
            ],

            // ================= 3. PIANO & KEYBOARD (5 Seri) =================
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Yamaha U1J Upright Acoustic Piano Ebony',
                'harga_awal' => 68500000,
                'harga_diskon' => 64900000,
                'stok' => 2,
                'gambar' => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Piano akustik upright standar konservatori musik dengan soundboard Solid Spruce dan aksi tuts yang sangat responsif.',
            ],
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Kawai GL-10 Classic Baby Grand Piano',
                'harga_awal' => 145000000,
                'harga_diskon' => null,
                'stok' => 1,
                'gambar' => 'https://images.unsplash.com/photo-1552422535-c45813c61732?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Baby grand piano mewah dengan mekanisme Millennium III Carbon Fiber untuk sentuhan pianissimo halus dan bertenaga.',
            ],
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Roland FP-90X Digital Stage Piano 88-Key',
                'harga_awal' => 28900000,
                'harga_diskon' => 26900000,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1513883049090-d0b7439799bf?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Digital piano portabel dengan tuts kayu PHA-50 hybrid dan mesin suara PureAcoustic Piano Modeling.',
            ],
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Korg Minilogue XD Polyphonic Analog Synth',
                'harga_awal' => 10800000,
                'harga_diskon' => 9950000,
                'stok' => 5,
                'gambar' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Synthesizer analog 4-voice berpanel kayu klasik dengan digital multi-engine dan efek stereo studio.',
            ],
            [
                'category' => 'Piano & Keyboard',
                'nama_produk' => 'Nord Stage 4 88-Key Hammer Action Keyboard',
                'harga_awal' => 64500000,
                'harga_diskon' => null,
                'stok' => 2,
                'gambar' => 'https://images.unsplash.com/photo-1571974599782-87624638275e?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Stage keyboard flagship dengan tuts Triple Sensor Hammer Action, mesin organ B3, dan layar OLED terdedikasi.',
            ],

            // ================= 4. BASS ELEKTRIK (5 Seri) =================
            [
                'category' => 'Bass Elektrik',
                'nama_produk' => 'Cort Artisan B4 Element Open Pore Natural',
                'harga_awal' => 7650000,
                'harga_diskon' => 6990000,
                'stok' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1462965326201-d02e4f455804?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Bass 4-senar modern dengan pickup Bartolini MK-1, preamp aktif 3-band, dan bridge MetalCraft M4 untuk low-end presisi.',
            ],
            [
                'category' => 'Bass Elektrik',
                'nama_produk' => 'Fender Player Jazz Bass Olympic White',
                'harga_awal' => 14200000,
                'harga_diskon' => null,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Karakter Jazz Bass ikonik dengan neck profil Modern C yang nyaman dan dua pickup single-coil punchy.',
            ],
            [
                'category' => 'Bass Elektrik',
                'nama_produk' => 'Music Man StingRay Special 4H Vintage Tobacco',
                'harga_awal' => 36500000,
                'harga_diskon' => 34200000,
                'stok' => 2,
                'gambar' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Bass legendaris dengan neck Roasted Maple, pickup Neodymium humbucker, dan preamp aktif 18-volt berdaya tinggi.',
            ],
            [
                'category' => 'Bass Elektrik',
                'nama_produk' => 'Ibanez SR505E 5-String Brown Mahogany',
                'harga_awal' => 11400000,
                'harga_diskon' => null,
                'stok' => 5,
                'gambar' => 'https://images.unsplash.com/photo-1510915228340-29c85a43dcfe?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Bass 5-senar ringan berbahan bodi Okoume dengan pickup Bartolini BH2 untuk nada hangat hingga slap modern.',
            ],
            [
                'category' => 'Bass Elektrik',
                'nama_produk' => 'Fender American Professional II Precision Bass',
                'harga_awal' => 27900000,
                'harga_diskon' => 25900000,
                'stok' => 3,
                'gambar' => 'https://images.unsplash.com/photo-1544785349-c4a5301826fd?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Standar industri rekaman dengan pickup V-Mod II Split-Coil Precision Bass dan profil neck 1963 C yang ergonomis.',
            ],

            // ================= 5. DRUM & PERKUSI (5 Seri) =================
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Yamaha Stage Custom Birch 5-Piece Shell Pack',
                'harga_awal' => 13800000,
                'harga_diskon' => 12900000,
                'stok' => 3,
                'gambar' => 'https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => '100% kayu Birch 6-ply dengan sistem mounting YESS untuk resonansi tom maksimal di panggung maupun studio.',
            ],
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Ludwig Classic Maple Vintage Snare 14x6.5',
                'harga_awal' => 9800000,
                'harga_diskon' => null,
                'stok' => 5,
                'gambar' => 'https://images.unsplash.com/photo-1543443258-92b04ad5ec6b?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Snare drum 7-ply North American Maple dengan karakter suara renyah, sensitif, dan proyeksi klasik.',
            ],
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Roland TD-07DMK V-Drums Electronic Kit',
                'harga_awal' => 11500000,
                'harga_diskon' => 10490000,
                'stok' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1524230659092-07f99a75c013?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Drum elektrik ringkas dengan pad mesh-head dual-ply senyap, konektivitas Bluetooth audio, dan modul suara realistis.',
            ],
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Zildjian K Custom Dark Cymbal Box Set',
                'harga_awal' => 16900000,
                'harga_diskon' => null,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1571327073757-71d13c24de30?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Set simbal perunggu B20 tempaan tangan dengan karakter nada gelap, hangat, dan musikal untuk jazz maupun pop.',
            ],
            [
                'category' => 'Drum & Perkusi',
                'nama_produk' => 'Tama Superstar Classic Maple 7-Piece Studio Kit',
                'harga_awal' => 19500000,
                'harga_diskon' => 18100000,
                'stok' => 2,
                'gambar' => 'https://images.unsplash.com/photo-1504653601220-f1a8ece25e4a?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Shell 100% Maple tipis dengan Star-Mount system dan lug klasik low-mass untuk resonansi sustain panjang.',
            ],

            // ================= 6. BIOLA & SAXOPHONE (5 Seri) =================
            [
                'category' => 'Biola & Saxophone',
                'nama_produk' => 'Yamaha V5SC 4/4 Handcrafted Acoustic Violin',
                'harga_awal' => 6400000,
                'harga_diskon' => 5950000,
                'stok' => 8,
                'gambar' => 'https://images.unsplash.com/photo-1612225330812-01a9c6b355ec?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Biola ukuran penuh dengan kayu Spruce dan Maple pilihan yang diukir tangan serta pernis minyak bernuansa klasik.',
            ],
            [
                'category' => 'Biola & Saxophone',
                'nama_produk' => 'Stentor Conservatoire 4/4 Orchestral Cello',
                'harga_awal' => 16500000,
                'harga_diskon' => null,
                'stok' => 3,
                'gambar' => 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Cello akustik orkestra dengan fingerboard Ebony asli, tailpiece Wittner, dan resonansi nada rendah yang dalam.',
            ],
            [
                'category' => 'Biola & Saxophone',
                'nama_produk' => 'Yamaha YAS-280 Gold Lacquer Alto Saxophone',
                'harga_awal' => 19500000,
                'harga_diskon' => 18200000,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Alto saxophone berbalut pernis emas klasik dengan ergonomis kunci presisi dan intonasi stabil untuk solo maupun big band.',
            ],
            [
                'category' => 'Biola & Saxophone',
                'nama_produk' => 'Selmer Paris Axos Tenor Saxophone Brass',
                'harga_awal' => 58000000,
                'harga_diskon' => null,
                'stok' => 2,
                'gambar' => 'https://images.unsplash.com/photo-1415201364774-f6f0bb35f28f?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Tenor saxophone buatan Prancis dengan ukiran tangan pada bell dan proyeksi suara hangat khas tradisi Selmer.',
            ],
            [
                'category' => 'Biola & Saxophone',
                'nama_produk' => 'Hofner AS-160-V Antiqued Stradivari Violin 4/4',
                'harga_awal' => 12900000,
                'harga_diskon' => 11800000,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1465821185615-20b3c2fbf41b?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Biola buatan Jerman dengan finishing antik bergaya Stradivarius dan set senar Pirastro Tonica untuk konser solo.',
            ],

            // ================= 7. AMPLIFIER & EFEK (5 Seri - FOTO AMPLI & PEDAL ASLI) =================
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Marshall DSL40CR 40W All-Tube Combo Amplifier',
                'harga_awal' => 12400000,
                'harga_diskon' => null,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1520166012956-add9ba0835cb?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Amplifier tabung EL34 legendaris dengan speaker Celestion V-Type 12 inci dan 4 mode gain klasik hingga modern.',
            ],
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Vox AC15C1 Custom All-Tube Guitar Combo Amp',
                'harga_awal' => 11200000,
                'harga_diskon' => 10450000,
                'stok' => 5,
                'gambar' => 'https://images.unsplash.com/photo-1563330232-57114bb0823c?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Amplifier tabung 15-watt ikonik dengan saluran Normal & Top Boost, tremolo analog, dan spring reverb klasik.',
            ],
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Fender 65 Twin Reverb 85W Vintage Tube Amp',
                'harga_awal' => 26500000,
                'harga_diskon' => 24900000,
                'stok' => 2,
                'gambar' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Standar clean tone panggung dunia dengan dual speaker Jensen 12 inci, tube vibrato, dan reverb penuh kehangatan.',
            ],
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Orange Rockerverb 50 MKIII All-Tube Head Amp',
                'harga_awal' => 29800000,
                'harga_diskon' => null,
                'stok' => 3,
                'gambar' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Head amplifier tabung Inggris bertenaga 50-watt dengan built-in attenuator dan karakter overdrive organik yang tebal.',
            ],
            [
                'category' => 'Amplifier & Efek',
                'nama_produk' => 'Boss GT-1000CORE Analog & DSP Pedalboard FX',
                'harga_awal' => 10500000,
                'harga_diskon' => 9750000,
                'stok' => 8,
                'gambar' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Prosesor multi-efek pedalboard 32-bit/96kHz dengan teknologi AIRD amp modeling dan ratusan efek studio.',
            ],
        ];

        foreach ($products as $item) {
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