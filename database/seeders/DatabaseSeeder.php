<?php

namespace Database\Seeders;

use App\Models\DetailFnb;
use App\Models\DetailTiket;
use App\Models\MasterBioskop;
use App\Models\MasterFilm;
use App\Models\MasterFnb;
use App\Models\MasterGenre;
use App\Models\MasterHargaTiket;
use App\Models\MasterJadwalTayang;
use App\Models\MasterKursi;
use App\Models\MasterMetodePembayaran;
use App\Models\MasterPromo;
use App\Models\MasterStudio;
use App\Models\MasterUser;
use App\Models\Pembayaran;
use App\Models\TransaksiTiket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. User
        $admin = MasterUser::create([
            'nama' => 'Admin Cinépolis',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
        ]);

        MasterUser::create([
            'nama' => 'Pajriah (Kasir Loket)',
            'username' => 'operator',
            'password' => Hash::make('operator123'),
            'role' => 'Operator',
        ]);

        // 2. Bioskop Cinépolis
        $b1 = MasterBioskop::create([
            'nama_bioskop' => 'Cinépolis Grand Mall',
            'alamat' => 'Jl. Jenderal Sudirman No. 18, Lantai 4',
            'kota' => 'Jakarta',
        ]);
        $b2 = MasterBioskop::create([
            'nama_bioskop' => 'Cinépolis Paris Van Java',
            'alamat' => 'Jl. Sukajadi No. 131-139, Sky Level',
            'kota' => 'Bandung',
        ]);
        $b3 = MasterBioskop::create([
            'nama_bioskop' => 'Cinépolis Tunjungan Plaza',
            'alamat' => 'Jl. Basuki Rachmat No. 8-12',
            'kota' => 'Surabaya',
        ]);

        // 3. Studio (Multi-Studio per Bioskop: Regular, Macro XE, VIP/Luxe)
        $studiosConfig = [
            // Jakarta (5 Studio)
            ['bioskop' => $b1, 'nama' => 'Studio 1', 'jenis' => 'Regular', 'rows' => ['A','B','C','D','E'], 'cols' => 8],
            ['bioskop' => $b1, 'nama' => 'Studio 2', 'jenis' => 'Regular', 'rows' => ['A','B','C','D','E'], 'cols' => 8],
            ['bioskop' => $b1, 'nama' => 'Studio 3 (Macro XE)', 'jenis' => 'Macro XE', 'rows' => ['A','B','C','D','E','F'], 'cols' => 8],
            ['bioskop' => $b1, 'nama' => 'Studio 4 (VIP/Luxe)', 'jenis' => 'VIP/Luxe', 'rows' => ['A','B','C','D'], 'cols' => 4],
            ['bioskop' => $b1, 'nama' => 'Studio 5 (VIP/Luxe)', 'jenis' => 'VIP/Luxe', 'rows' => ['A','B','C','D'], 'cols' => 4],
            // Bandung (3 Studio)
            ['bioskop' => $b2, 'nama' => 'Studio 1', 'jenis' => 'Regular', 'rows' => ['A','B','C','D','E'], 'cols' => 8],
            ['bioskop' => $b2, 'nama' => 'Studio 2 (Macro XE)', 'jenis' => 'Macro XE', 'rows' => ['A','B','C','D','E'], 'cols' => 8],
            ['bioskop' => $b2, 'nama' => 'Studio 3 (VIP/Luxe)', 'jenis' => 'VIP/Luxe', 'rows' => ['A','B','C','D'], 'cols' => 4],
            // Surabaya (3 Studio)
            ['bioskop' => $b3, 'nama' => 'Studio 1', 'jenis' => 'Regular', 'rows' => ['A','B','C','D','E'], 'cols' => 8],
            ['bioskop' => $b3, 'nama' => 'Studio 2 (Macro XE)', 'jenis' => 'Macro XE', 'rows' => ['A','B','C','D','E'], 'cols' => 8],
            ['bioskop' => $b3, 'nama' => 'Studio 3 (VIP/Luxe)', 'jenis' => 'VIP/Luxe', 'rows' => ['A','B','C','D'], 'cols' => 4],
        ];

        $studios = collect();
        foreach ($studiosConfig as $cfg) {
            $kapasitas = count($cfg['rows']) * $cfg['cols'];
            $studio = MasterStudio::create([
                'id_bioskop' => $cfg['bioskop']->id_bioskop,
                'nama_studio' => $cfg['nama'],
                'kapasitas' => $kapasitas,
                'jenis_studio' => $cfg['jenis'],
            ]);

            $kursiRows = [];
            foreach ($cfg['rows'] as $row) {
                for ($c = 1; $c <= $cfg['cols']; $c++) {
                    $kursiRows[] = [
                        'id_studio' => $studio->id_studio,
                        'baris' => $row,
                        'nomor_kursi' => $row . $c,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            MasterKursi::insert($kursiRows);
            $studios->push($studio);
        }

        // 4. Genre
        $gAction = MasterGenre::create(['nama_genre' => 'Action']);
        $gSciFi = MasterGenre::create(['nama_genre' => 'Sci-Fi']);
        $gDrama = MasterGenre::create(['nama_genre' => 'Drama']);
        $gHorror = MasterGenre::create(['nama_genre' => 'Horror']);
        $gAnim = MasterGenre::create(['nama_genre' => 'Animation']);

        // 5. Film (Rating SU, R13+, D17+)
        $f1 = MasterFilm::create([
            'id_genre' => $gSciFi->id_genre,
            'judul_film' => 'Interstellar: Beyond Horizon',
            'durasi' => 164,
            'rating_usia' => 'R13+',
            'sinopsis' => 'Tim penjelajah luar angkasa menembus lubang cacing baru demi menemukan planet layak huni bagi umat manusia.',
            'poster' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=500&q=80',
        ]);
        $f2 = MasterFilm::create([
            'id_genre' => $gAction->id_genre,
            'judul_film' => 'Shadow of Nusantara',
            'durasi' => 132,
            'rating_usia' => 'D17+',
            'sinopsis' => 'Mantan agen intelijen harus menggagalkan sindikat siber internasional sebelum jaringan vital nasional lumpuh.',
            'poster' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=500&q=80',
        ]);
        $f3 = MasterFilm::create([
            'id_genre' => $gDrama->id_genre,
            'judul_film' => 'Melody in Autumn',
            'durasi' => 118,
            'rating_usia' => 'SU',
            'sinopsis' => 'Kisah hangat dua musisi muda yang dipertemukan dalam sebuah konser musim gugur terakhir.',
            'poster' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=500&q=80',
        ]);
        $f4 = MasterFilm::create([
            'id_genre' => $gHorror->id_genre,
            'judul_film' => 'Misteri Rumah Tua',
            'durasi' => 110,
            'rating_usia' => 'D17+',
            'sinopsis' => 'Sebuah keluarga yang pindah ke rumah peninggalan kolonial mulai mengalami kejadian misterius setiap tengah malam.',
            'poster' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=500&q=80',
        ]);
        $f5 = MasterFilm::create([
            'id_genre' => $gAnim->id_genre,
            'judul_film' => 'Skybound Guardians',
            'durasi' => 105,
            'rating_usia' => 'SU',
            'sinopsis' => 'Petualangan penuh keajaiban dua bersaudara penunggang awan yang melindungi pulau terapung.',
            'poster' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=500&q=80',
        ]);

        // 6. Harga Tiket (Regular, Macro XE, VIP/Luxe)
        $hRegWd = MasterHargaTiket::create(['jenis_hari' => 'Weekday', 'jenis_studio' => 'Regular', 'harga' => 45000]);
        $hRegWe = MasterHargaTiket::create(['jenis_hari' => 'Weekend', 'jenis_studio' => 'Regular', 'harga' => 55000]);
        $hMxeWd = MasterHargaTiket::create(['jenis_hari' => 'Weekday', 'jenis_studio' => 'Macro XE', 'harga' => 65000]);
        $hMxeWe = MasterHargaTiket::create(['jenis_hari' => 'Weekend', 'jenis_studio' => 'Macro XE', 'harga' => 75000]);
        $hVipWd = MasterHargaTiket::create(['jenis_hari' => 'Weekday', 'jenis_studio' => 'VIP/Luxe', 'harga' => 125000]);
        $hVipWe = MasterHargaTiket::create(['jenis_hari' => 'Weekend', 'jenis_studio' => 'VIP/Luxe', 'harga' => 150000]);

        // 7. Jadwal Tayang
        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();

        $j1 = MasterJadwalTayang::create(['id_film' => $f1->id_film, 'id_studio' => $studios[0]->id_studio, 'id_harga' => $hRegWd->id_harga, 'tanggal' => $today, 'jam_tayang' => '13:00:00']);
        $j2 = MasterJadwalTayang::create(['id_film' => $f2->id_film, 'id_studio' => $studios[1]->id_studio, 'id_harga' => $hRegWd->id_harga, 'tanggal' => $today, 'jam_tayang' => '15:30:00']);
        MasterJadwalTayang::create(['id_film' => $f1->id_film, 'id_studio' => $studios[1]->id_studio, 'id_harga' => $hRegWe->id_harga, 'tanggal' => $today, 'jam_tayang' => '19:00:00']);
        MasterJadwalTayang::create(['id_film' => $f1->id_film, 'id_studio' => $studios[2]->id_studio, 'id_harga' => $hMxeWd->id_harga, 'tanggal' => $today, 'jam_tayang' => '16:15:00']);
        $j5 = MasterJadwalTayang::create(['id_film' => $f2->id_film, 'id_studio' => $studios[3]->id_studio, 'id_harga' => $hVipWd->id_harga, 'tanggal' => $today, 'jam_tayang' => '19:30:00']);
        MasterJadwalTayang::create(['id_film' => $f1->id_film, 'id_studio' => $studios[4]->id_studio, 'id_harga' => $hVipWe->id_harga, 'tanggal' => $tomorrow, 'jam_tayang' => '20:00:00']);
        MasterJadwalTayang::create(['id_film' => $f3->id_film, 'id_studio' => $studios[5]->id_studio, 'id_harga' => $hRegWd->id_harga, 'tanggal' => $today, 'jam_tayang' => '14:00:00']);
        MasterJadwalTayang::create(['id_film' => $f4->id_film, 'id_studio' => $studios[6]->id_studio, 'id_harga' => $hMxeWd->id_harga, 'tanggal' => $today, 'jam_tayang' => '18:45:00']);
        MasterJadwalTayang::create(['id_film' => $f3->id_film, 'id_studio' => $studios[7]->id_studio, 'id_harga' => $hVipWd->id_harga, 'tanggal' => $today, 'jam_tayang' => '20:15:00']);
        MasterJadwalTayang::create(['id_film' => $f5->id_film, 'id_studio' => $studios[8]->id_studio, 'id_harga' => $hRegWd->id_harga, 'tanggal' => $tomorrow, 'jam_tayang' => '13:30:00']);
        MasterJadwalTayang::create(['id_film' => $f4->id_film, 'id_studio' => $studios[10]->id_studio, 'id_harga' => $hVipWd->id_harga, 'tanggal' => $tomorrow, 'jam_tayang' => '19:45:00']);

        // 8. Metode Pembayaran
        $mCash = MasterMetodePembayaran::create(['nama_metode' => 'Tunai di Kasir']);
        $mQris = MasterMetodePembayaran::create(['nama_metode' => 'QRIS']);
        $mDebit = MasterMetodePembayaran::create(['nama_metode' => 'Kartu Debit / Kredit']);
        MasterMetodePembayaran::create(['nama_metode' => 'Transfer Bank / VA']);
        MasterMetodePembayaran::create(['nama_metode' => 'Poin / Voucher Member']);

        // 9. Promo (%)
        $p10 = MasterPromo::create([
            'kode_promo' => 'HEMAT10',
            'diskon' => 10,
            'periode_mulai' => now()->subDays(5)->toDateString(),
            'periode_selesai' => now()->addMonths(2)->toDateString(),
        ]);
        $p20 = MasterPromo::create([
            'kode_promo' => 'VIPSPECIAL20',
            'diskon' => 20,
            'periode_mulai' => now()->subDays(5)->toDateString(),
            'periode_selesai' => now()->addMonths(2)->toDateString(),
        ]);
        MasterPromo::create([
            'kode_promo' => 'WEEKEND15',
            'diskon' => 15,
            'periode_mulai' => now()->subDays(2)->toDateString(),
            'periode_selesai' => now()->addMonth()->toDateString(),
        ]);

        // 10. F&B / Concession (Popcorn, Minuman, Paket Combo)
        $fnbCombo1 = MasterFnb::create([
            'nama_item' => 'Combo Cinépolis Couple',
            'kategori' => 'Paket Combo',
            'harga' => 75000,
            'stok' => 100,
            'deskripsi' => '1 Popcorn Caramel Jumbo + 2 Soft Drink / Iced Tea Large',
        ]);
        $fnbCombo2 = MasterFnb::create([
            'nama_item' => 'Combo Solo Hemat',
            'kategori' => 'Paket Combo',
            'harga' => 45000,
            'stok' => 100,
            'deskripsi' => '1 Popcorn Salted Medium + 1 Iced Lemon Tea Regular',
        ]);
        MasterFnb::create([
            'nama_item' => 'Popcorn Caramel Large',
            'kategori' => 'Popcorn',
            'harga' => 42000,
            'stok' => 80,
            'deskripsi' => 'Popcorn karamel hangat renyah ukuran besar',
        ]);
        MasterFnb::create([
            'nama_item' => 'Crispy Nachos Cheese',
            'kategori' => 'Snack',
            'harga' => 38000,
            'stok' => 60,
            'deskripsi' => 'Tortilla chips gurih dengan saus keju cheddar hangat',
        ]);
        MasterFnb::create([
            'nama_item' => 'Iced Lemon Tea Jumbo',
            'kategori' => 'Minuman',
            'harga' => 25000,
            'stok' => 120,
            'deskripsi' => 'Teh lemon segar dingin ukuran jumbo',
        ]);
        MasterFnb::create([
            'nama_item' => 'Air Mineral 600ml',
            'kategori' => 'Minuman',
            'harga' => 15000,
            'stok' => 150,
            'deskripsi' => 'Air mineral dingin kemasan botol',
        ]);

        // Sample A: Transaksi Regular Studio 2 + F&B Combo + Promo 10%
        $kursiS2 = MasterKursi::where('id_studio', $j2->id_studio)->whereIn('nomor_kursi', ['C4', 'C5'])->get();
        $subTiketA = $j2->hargaTiket->harga * $kursiS2->count();
        $subFnbA = $fnbCombo1->harga;
        $subA = $subTiketA + $subFnbA;
        $discA = (int) round($subA * ($p10->diskon / 100));
        $totA = $subA - $discA;

        $trxA = TransaksiTiket::create([
            'kode_transaksi' => 'CNP-' . now()->format('Ymd') . '-0001',
            'id_user' => $admin->id_user,
            'id_promo' => $p10->id_promo,
            'nama_pelanggan' => 'Budi Santoso',
            'no_hp_pelanggan' => '081234567801',
            'tanggal_transaksi' => now()->subHours(3),
            'jenis_booking' => 'Regular',
            'subtotal_tiket' => $subTiketA,
            'subtotal_fnb' => $subFnbA,
            'subtotal' => $subA,
            'persen_diskon' => $p10->diskon,
            'nominal_diskon' => $discA,
            'total_bayar' => $totA,
            'uang_bayar' => $totA,
            'kembalian' => 0,
            'status' => 'Lunas',
        ]);
        foreach ($kursiS2 as $k) {
            DetailTiket::create([
                'id_transaksi' => $trxA->id_transaksi,
                'id_jadwal' => $j2->id_jadwal,
                'id_kursi' => $k->id_kursi,
                'harga_tiket' => $j2->hargaTiket->harga,
            ]);
        }
        DetailFnb::create([
            'id_transaksi' => $trxA->id_transaksi,
            'id_fnb' => $fnbCombo1->id_fnb,
            'qty' => 1,
            'harga_satuan' => $fnbCombo1->harga,
            'subtotal' => $fnbCombo1->harga,
        ]);
        Pembayaran::create([
            'id_transaksi' => $trxA->id_transaksi,
            'id_pembayaran' => $mQris->id_pembayaran,
            'jumlah_bayar' => $totA,
            'tanggal_bayar' => now()->subHours(3),
            'referensi_bayar' => 'QRIS-882910',
            'status_bayar' => 'Lunas',
        ]);

        // Sample B: Transaksi VIP/Luxe Studio 4 + F&B + Promo 20%
        $kursiVip = MasterKursi::where('id_studio', $j5->id_studio)->whereIn('nomor_kursi', ['B2', 'B3'])->get();
        $subTiketB = $j5->hargaTiket->harga * $kursiVip->count();
        $subFnbB = $fnbCombo2->harga;
        $subB = $subTiketB + $subFnbB;
        $discB = (int) round($subB * ($p20->diskon / 100));
        $totB = $subB - $discB;

        $trxB = TransaksiTiket::create([
            'kode_transaksi' => 'VIP-' . now()->format('Ymd') . '-0002',
            'id_user' => $admin->id_user,
            'id_promo' => $p20->id_promo,
            'nama_pelanggan' => 'Siti Nurhaliza',
            'no_hp_pelanggan' => '081398765432',
            'tanggal_transaksi' => now()->subHours(2),
            'jenis_booking' => 'VIP/Luxe',
            'tipe_vip' => 'Per Kursi VIP/Luxe',
            'layanan_vip' => 'Welcome Drink, Priority Lounge, Selimut & Bantal Recliner',
            'subtotal_tiket' => $subTiketB,
            'subtotal_fnb' => $subFnbB,
            'subtotal' => $subB,
            'persen_diskon' => $p20->diskon,
            'nominal_diskon' => $discB,
            'total_bayar' => $totB,
            'uang_bayar' => $totB,
            'kembalian' => 0,
            'status' => 'Lunas',
        ]);
        foreach ($kursiVip as $k) {
            DetailTiket::create([
                'id_transaksi' => $trxB->id_transaksi,
                'id_jadwal' => $j5->id_jadwal,
                'id_kursi' => $k->id_kursi,
                'harga_tiket' => $j5->hargaTiket->harga,
            ]);
        }
        DetailFnb::create([
            'id_transaksi' => $trxB->id_transaksi,
            'id_fnb' => $fnbCombo2->id_fnb,
            'qty' => 1,
            'harga_satuan' => $fnbCombo2->harga,
            'subtotal' => $fnbCombo2->harga,
        ]);
        Pembayaran::create([
            'id_transaksi' => $trxB->id_transaksi,
            'id_pembayaran' => $mDebit->id_pembayaran,
            'jumlah_bayar' => $totB,
            'tanggal_bayar' => now()->subHours(2),
            'referensi_bayar' => 'EDC-VIP-99210',
            'status_bayar' => 'Lunas',
        ]);

        // Sample C: Pending Cash
        $kursiS1 = MasterKursi::where('id_studio', $j1->id_studio)->whereIn('nomor_kursi', ['D3', 'D4'])->get();
        $subTiketC = $j1->hargaTiket->harga * $kursiS1->count();

        $trxC = TransaksiTiket::create([
            'kode_transaksi' => 'CNP-' . now()->format('Ymd') . '-0003',
            'id_user' => $admin->id_user,
            'id_promo' => null,
            'nama_pelanggan' => 'Andi Pratama',
            'no_hp_pelanggan' => '085611223344',
            'tanggal_transaksi' => now()->subMinutes(45),
            'jenis_booking' => 'Regular',
            'subtotal_tiket' => $subTiketC,
            'subtotal_fnb' => 0,
            'subtotal' => $subTiketC,
            'persen_diskon' => 0,
            'nominal_diskon' => 0,
            'total_bayar' => $subTiketC,
            'uang_bayar' => 0,
            'kembalian' => 0,
            'status' => 'Pending',
        ]);
        foreach ($kursiS1 as $k) {
            DetailTiket::create([
                'id_transaksi' => $trxC->id_transaksi,
                'id_jadwal' => $j1->id_jadwal,
                'id_kursi' => $k->id_kursi,
                'harga_tiket' => $j1->hargaTiket->harga,
            ]);
        }
        Pembayaran::create([
            'id_transaksi' => $trxC->id_transaksi,
            'id_pembayaran' => $mCash->id_pembayaran,
            'jumlah_bayar' => $subTiketC,
            'tanggal_bayar' => null,
            'referensi_bayar' => 'LOKET-PENDING',
            'status_bayar' => 'Pending',
        ]);
    }
}