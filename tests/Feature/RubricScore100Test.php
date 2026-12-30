<?php

namespace Tests\Feature;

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
use App\Models\TransaksiTiket;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RubricScore100Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_01_login_dashboard_and_logout_rubric(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/login')->assertOk()->assertSee('Masuk ke Panel Cin');

        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])->assertRedirect(route('dashboard'));

        $res = $this->get('/');
        $res->assertOk()->assertSee('Cinépolis')->assertSee('Pendapatan Lunas');
        $this->assertStringContainsString('no-store', (string) $res->headers->get('Cache-Control'));

        $this->post('/logout')->assertRedirect(route('login'));
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_02_all_master_data_and_fnb_crud(): void
    {
        $admin = MasterUser::where('username', 'admin')->first();
        $this->actingAs($admin);

        // 1. Bioskop
        $this->get('/master/bioskop')->assertOk();
        $this->post('/master/bioskop', ['nama_bioskop' => 'Cinépolis Medan', 'alamat' => 'Jl Test', 'kota' => 'Medan'])->assertRedirect();
        $b = MasterBioskop::where('nama_bioskop', 'Cinépolis Medan')->firstOrFail();
        $this->put("/master/bioskop/{$b->id_bioskop}", ['nama_bioskop' => 'Cinépolis Medan Plaza', 'alamat' => 'Jl Baru', 'kota' => 'Medan'])->assertRedirect();
        $this->assertEquals('Cinépolis Medan Plaza', $b->fresh()->nama_bioskop);
        $this->delete("/master/bioskop/{$b->id_bioskop}")->assertRedirect();

        // 2. Genre
        $this->get('/master/genre')->assertOk();
        $this->post('/master/genre', ['nama_genre' => 'Documentary'])->assertRedirect();
        $g = MasterGenre::where('nama_genre', 'Documentary')->firstOrFail();
        $this->put("/master/genre/{$g->id_genre}", ['nama_genre' => 'Docu Rev'])->assertRedirect();
        $this->delete("/master/genre/{$g->id_genre}")->assertRedirect();

        // 3. Studio + 4. Kursi
        $this->get('/master/studio')->assertOk();
        $bioskop = MasterBioskop::first();
        $this->post('/master/studio', ['id_bioskop' => $bioskop->id_bioskop, 'nama_studio' => 'Studio 99', 'kapasitas' => 20, 'jenis_studio' => 'VIP/Luxe'])->assertRedirect();
        $s = MasterStudio::where('nama_studio', 'Studio 99')->firstOrFail();
        $this->put("/master/studio/{$s->id_studio}", ['id_bioskop' => $bioskop->id_bioskop, 'nama_studio' => 'Studio 99 Luxe', 'kapasitas' => 24, 'jenis_studio' => 'VIP/Luxe'])->assertRedirect();

        $this->get('/master/kursi')->assertOk();
        $this->post('/master/kursi/generate', ['id_studio' => $s->id_studio, 'jumlah_baris' => 2, 'kursi_per_baris' => 3])->assertRedirect();
        $this->assertEquals(6, MasterKursi::where('id_studio', $s->id_studio)->count());
        $this->post('/master/kursi', ['id_studio' => $s->id_studio, 'baris' => 'Z', 'nomor_kursi' => 'Z1'])->assertRedirect();
        $k = MasterKursi::where('id_studio', $s->id_studio)->where('nomor_kursi', 'Z1')->firstOrFail();
        $this->put("/master/kursi/{$k->id_kursi}", ['id_studio' => $s->id_studio, 'baris' => 'Z', 'nomor_kursi' => 'Z9'])->assertRedirect();
        $this->delete("/master/kursi/{$k->id_kursi}")->assertRedirect();
        $this->delete("/master/studio/{$s->id_studio}")->assertRedirect();

        // 5. Film
        $this->get('/master/film')->assertOk();
        $genre = MasterGenre::first();
        $this->post('/master/film', ['id_genre' => $genre->id_genre, 'judul_film' => 'MDPL', 'durasi' => 115, 'rating_usia' => 'R13+', 'sinopsis' => 'Sinopsis MDPL'])->assertRedirect();
        $f = MasterFilm::where('judul_film', 'MDPL')->firstOrFail();
        $this->put("/master/film/{$f->id_film}", ['id_genre' => $genre->id_genre, 'judul_film' => 'MDPL Rev', 'durasi' => 125, 'rating_usia' => 'D17+', 'sinopsis' => 'Rev'])->assertRedirect();
        $this->delete("/master/film/{$f->id_film}")->assertRedirect();

        // 6. Harga Tiket
        $this->get('/master/harga')->assertOk();
        $this->post('/master/harga', ['jenis_hari' => 'Holiday', 'jenis_studio' => 'VIP/Luxe', 'harga' => 175000])->assertRedirect();
        $h = MasterHargaTiket::where('harga', 175000)->firstOrFail();
        $this->put("/master/harga/{$h->id_harga}", ['jenis_hari' => 'Holiday', 'jenis_studio' => 'VIP/Luxe', 'harga' => 185000])->assertRedirect();
        $this->delete("/master/harga/{$h->id_harga}")->assertRedirect();

        // 7. Jadwal
        $this->get('/master/jadwal')->assertOk();
        $film = MasterFilm::first();
        $studio = MasterStudio::first();
        $harga = MasterHargaTiket::first();
        $this->post('/master/jadwal', ['id_film' => $film->id_film, 'id_studio' => $studio->id_studio, 'id_harga' => $harga->id_harga, 'tanggal' => now()->addDays(3)->toDateString(), 'jam_tayang' => '21:00'])->assertRedirect();
        $j = MasterJadwalTayang::latest('id_jadwal')->firstOrFail();
        $this->put("/master/jadwal/{$j->id_jadwal}", ['id_film' => $film->id_film, 'id_studio' => $studio->id_studio, 'id_harga' => $harga->id_harga, 'tanggal' => now()->addDays(4)->toDateString(), 'jam_tayang' => '21:30'])->assertRedirect();
        $this->delete("/master/jadwal/{$j->id_jadwal}")->assertRedirect();

        // 8. Metode Pembayaran
        $this->get('/master/metode')->assertOk();
        $this->post('/master/metode', ['nama_metode' => 'VA Mandiri'])->assertRedirect();
        $m = MasterMetodePembayaran::where('nama_metode', 'VA Mandiri')->firstOrFail();
        $this->put("/master/metode/{$m->id_pembayaran}", ['nama_metode' => 'VA BSI'])->assertRedirect();
        $this->delete("/master/metode/{$m->id_pembayaran}")->assertRedirect();

        // 9. Promo (%)
        $this->get('/master/promo')->assertOk();
        $this->post('/master/promo', ['kode_promo' => 'TEST25', 'diskon' => 25, 'periode_mulai' => now()->toDateString(), 'periode_selesai' => now()->addWeek()->toDateString()])->assertRedirect();
        $p = MasterPromo::where('kode_promo', 'TEST25')->firstOrFail();
        $this->put("/master/promo/{$p->id_promo}", ['kode_promo' => 'TEST30', 'diskon' => 30, 'periode_mulai' => now()->toDateString(), 'periode_selesai' => now()->addWeek()->toDateString()])->assertRedirect();
        $this->delete("/master/promo/{$p->id_promo}")->assertRedirect();

        // 10. User
        $this->get('/master/user')->assertOk();
        $this->post('/master/user', ['nama' => 'Kasir Baru', 'username' => 'kasir99', 'password' => 'secret123', 'role' => 'Operator'])->assertRedirect();
        $u = MasterUser::where('username', 'kasir99')->firstOrFail();
        $this->put("/master/user/{$u->id_user}", ['nama' => 'Kasir Senior', 'username' => 'kasir99', 'role' => 'Admin'])->assertRedirect();
        $this->delete("/master/user/{$u->id_user}")->assertRedirect();

        // 11. F&B / Concession
        $this->get('/master/fnb')->assertOk();
        $this->post('/master/fnb', ['nama_item' => 'Popcorn Keju', 'kategori' => 'Popcorn', 'harga' => 40000, 'stok' => 30, 'deskripsi' => 'Gurih'])->assertRedirect();
        $fnb = MasterFnb::where('nama_item', 'Popcorn Keju')->firstOrFail();
        $this->put("/master/fnb/{$fnb->id_fnb}", ['nama_item' => 'Popcorn Keju XL', 'kategori' => 'Popcorn', 'harga' => 48000, 'stok' => 25, 'deskripsi' => 'Extra Large'])->assertRedirect();
        $this->assertEquals(48000, $fnb->fresh()->harga);
        $this->delete("/master/fnb/{$fnb->id_fnb}")->assertRedirect();
    }

    public function test_03_film_first_booking_with_fnb_vip_and_laporan(): void
    {
        $admin = MasterUser::where('username', 'admin')->first();
        $this->actingAs($admin);

        // Booking Regular Studio 2 + F&B Combo + Promo 10% + Uang Tunai Kembalian
        $this->get('/transaksi/booking-reguler')->assertOk()->assertSee('Pilih Film Sedang Tayang');
        $studio2 = MasterStudio::where('nama_studio', 'Studio 2')->firstOrFail();
        $jadwalS2 = MasterJadwalTayang::where('id_studio', $studio2->id_studio)->firstOrFail();
        $kursiA1A2 = MasterKursi::where('id_studio', $studio2->id_studio)->whereIn('nomor_kursi', ['A1', 'A2'])->pluck('id_kursi')->all();
        $promo10 = MasterPromo::where('kode_promo', 'HEMAT10')->firstOrFail();
        $metode = MasterMetodePembayaran::firstOrFail();
        $fnb = MasterFnb::firstOrFail();
        $stokAwal = $fnb->stok;

        $this->getJson("/transaksi/jadwal/{$jadwalS2->id_jadwal}/kursi")->assertOk()->assertJsonFragment(['studio' => 'Studio 2']);

        $this->post('/transaksi', [
            'id_jadwal' => $jadwalS2->id_jadwal,
            'kursi_ids' => $kursiA1A2,
            'fnb' => [$fnb->id_fnb => 2],
            'nama_pelanggan' => 'Rina Studio 2',
            'no_hp_pelanggan' => '0811111111',
            'id_promo' => $promo10->id_promo,
            'id_pembayaran' => $metode->id_pembayaran,
            'uang_bayar' => 300000,
            'status' => 'Lunas',
        ])->assertRedirect();

        $trxReg = TransaksiTiket::where('nama_pelanggan', 'Rina Studio 2')->firstOrFail();
        $expectedSub = ($jadwalS2->hargaTiket->harga * 2) + ($fnb->harga * 2);
        $expectedTotal = $expectedSub - (int) round($expectedSub * 0.10);
        $this->assertEquals($expectedTotal, $trxReg->total_bayar);
        $this->assertEquals(300000 - $expectedTotal, $trxReg->kembalian);
        $this->assertEquals($stokAwal - 2, $fnb->fresh()->stok);

        // Double booking rejected
        $this->post('/transaksi', [
            'id_jadwal' => $jadwalS2->id_jadwal,
            'kursi_ids' => [$kursiA1A2[0]],
            'nama_pelanggan' => 'Dobel Seat',
            'id_pembayaran' => $metode->id_pembayaran,
            'status' => 'Lunas',
        ])->assertSessionHasErrors('kursi_ids');

        // Struk renders F&B voucher & Studio 2
        $this->get("/transaksi/{$trxReg->id_transaksi}/struk")->assertOk()->assertSee('Studio 2')->assertSee($fnb->nama_item);

        // Booking VIP/Luxe
        $this->get('/transaksi/booking-vip')->assertOk();
        $studioVip = MasterStudio::where('jenis_studio', 'VIP/Luxe')->firstOrFail();
        $jadwalVip = MasterJadwalTayang::where('id_studio', $studioVip->id_studio)->firstOrFail();
        $kursiVip = MasterKursi::where('id_studio', $studioVip->id_studio)->whereIn('nomor_kursi', ['A1', 'A2'])->pluck('id_kursi')->all();

        $this->post('/transaksi', [
            'id_jadwal' => $jadwalVip->id_jadwal,
            'kursi_ids' => $kursiVip,
            'nama_pelanggan' => 'Sultan VIP',
            'id_pembayaran' => $metode->id_pembayaran,
            'status' => 'Lunas',
            'tipe_vip' => 'Per Kursi VIP/Luxe',
            'layanan_vip' => ['Welcome Drink', 'Priority Lounge'],
        ])->assertRedirect();

        $trxVip = TransaksiTiket::where('nama_pelanggan', 'Sultan VIP')->firstOrFail();
        $this->assertEquals('VIP/Luxe', $trxVip->jenis_booking);
        $this->get("/transaksi/{$trxVip->id_transaksi}/struk")->assertOk()->assertSee('VIP/LUXE TICKET');

        // Update transaksi + Laporan filter VIP/Luxe + Delete transaksi
        $this->put("/transaksi/{$trxReg->id_transaksi}", [
            'nama_pelanggan' => 'Rina Verified',
            'no_hp_pelanggan' => '0811111111',
            'id_pembayaran' => $metode->id_pembayaran,
            'referensi_bayar' => 'LUNAS-001',
            'status' => 'Lunas',
        ])->assertRedirect();

        $this->get('/transaksi')->assertOk()->assertSee('Sultan VIP');
        $this->get('/laporan')->assertOk()->assertSee('Sultan VIP');
        $this->get('/laporan?jenis_booking=VIP%2FLuxe&status=Lunas')->assertOk()->assertSee('Sultan VIP')->assertDontSee('Rina Verified');

        $this->delete("/transaksi/{$trxReg->id_transaksi}")->assertRedirect();
        $this->assertNull($trxReg->fresh());
    }

    public function test_04_bugfix_regressions_stock_reactivation_schedule_and_password(): void
    {
        $admin = MasterUser::where('username', 'admin')->first();
        $this->actingAs($admin);

        // 1. Create & update user password -> login with new password works
        $this->post('/master/user', ['nama' => 'Kasir Uji', 'username' => 'kasiruji', 'password' => 'awal1234', 'role' => 'Operator'])->assertRedirect();
        $u = MasterUser::where('username', 'kasiruji')->firstOrFail();
        $this->put("/master/user/{$u->id_user}", ['nama' => 'Kasir Uji', 'username' => 'kasiruji', 'password' => 'baru5678', 'role' => 'Operator'])->assertRedirect();

        // 2. Duplicate schedule in same studio + date + time is blocked
        $film = MasterFilm::firstOrFail();
        $studio = MasterStudio::firstOrFail();
        $harga = MasterHargaTiket::firstOrFail();
        $tgl = now()->addDays(10)->toDateString();
        $this->post('/master/jadwal', ['id_film' => $film->id_film, 'id_studio' => $studio->id_studio, 'id_harga' => $harga->id_harga, 'tanggal' => $tgl, 'jam_tayang' => '20:00'])->assertSessionHasNoErrors();
        $this->post('/master/jadwal', ['id_film' => $film->id_film, 'id_studio' => $studio->id_studio, 'id_harga' => $harga->id_harga, 'tanggal' => $tgl, 'jam_tayang' => '20:00'])->assertSessionHasErrors('jam_tayang');

        // 3. F&B stock restores on Batal & Delete, and Batal -> Lunas blocks double-booking
        $studio2 = MasterStudio::where('nama_studio', 'Studio 2')->firstOrFail();
        $jadwalS2 = MasterJadwalTayang::where('id_studio', $studio2->id_studio)->firstOrFail();
        $seat = MasterKursi::where('id_studio', $studio2->id_studio)->where('nomor_kursi', 'B1')->firstOrFail();
        $metode = MasterMetodePembayaran::firstOrFail();
        $fnb = MasterFnb::firstOrFail();
        $stokAwal = $fnb->stok;

        $this->post('/transaksi', [
            'id_jadwal' => $jadwalS2->id_jadwal,
            'kursi_ids' => [$seat->id_kursi],
            'fnb' => [$fnb->id_fnb => 3],
            'nama_pelanggan' => 'Budi Batal',
            'id_pembayaran' => $metode->id_pembayaran,
            'status' => 'Pending',
        ])->assertRedirect();

        $trx1 = TransaksiTiket::where('nama_pelanggan', 'Budi Batal')->firstOrFail();
        $this->assertEquals($stokAwal - 3, $fnb->fresh()->stok);

        // Cancel trx1 -> stock restored & seat freed
        $this->put("/transaksi/{$trx1->id_transaksi}", [
            'nama_pelanggan' => 'Budi Batal',
            'id_pembayaran' => $metode->id_pembayaran,
            'status' => 'Batal',
        ])->assertSessionHasNoErrors();
        $this->assertEquals($stokAwal, $fnb->fresh()->stok);

        // Another customer books the freed seat B1
        $this->post('/transaksi', [
            'id_jadwal' => $jadwalS2->id_jadwal,
            'kursi_ids' => [$seat->id_kursi],
            'fnb' => [$fnb->id_fnb => 2],
            'nama_pelanggan' => 'Sari Baru',
            'id_pembayaran' => $metode->id_pembayaran,
            'status' => 'Lunas',
        ])->assertRedirect();
        $this->assertEquals($stokAwal - 2, $fnb->fresh()->stok);

        // Attempting to reactivate trx1 from Batal -> Lunas must be blocked (seat conflict)
        $this->put("/transaksi/{$trx1->id_transaksi}", [
            'nama_pelanggan' => 'Budi Batal',
            'id_pembayaran' => $metode->id_pembayaran,
            'status' => 'Lunas',
        ])->assertSessionHasErrors('status');

        // Deleting active trx2 restores its 2 F&B stock
        $trx2 = TransaksiTiket::where('nama_pelanggan', 'Sari Baru')->firstOrFail();
        $this->delete("/transaksi/{$trx2->id_transaksi}")->assertRedirect();
        $this->assertEquals($stokAwal, $fnb->fresh()->stok);

        // 4. Malformed dates in Laporan never throw 500
        $this->get('/laporan?tanggal_mulai=invalid&tanggal_selesai=bad-date')->assertOk();

        // 5. Logout and verify kasiruji can login with updated password
        $this->post('/logout')->assertRedirect(route('login'));
        $this->post('/login', ['username' => 'kasiruji', 'password' => 'baru5678'])->assertRedirect(route('dashboard'));
    }

    public function test_05_film_poster_upload_base64_file_and_long_url(): void
    {
        $admin = MasterUser::where('username', 'admin')->first();
        $this->actingAs($admin);
        $genre = MasterGenre::firstOrFail();

        // 1. Upload via browser-compressed base64 poster_data
        $tinyPngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        $this->post('/master/film', [
            'id_genre' => $genre->id_genre,
            'judul_film' => 'Film Upload Base64',
            'durasi' => 110,
            'rating_usia' => 'R13+',
            'sinopsis' => 'Tes upload poster base64',
            'poster_data' => $tinyPngBase64,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $f1 = MasterFilm::where('judul_film', 'Film Upload Base64')->firstOrFail();
        $this->assertEquals($tinyPngBase64, $f1->posterSrc());
        $this->get('/master/film')->assertOk()->assertSee($tinyPngBase64);

        // Editing title without uploading new poster must preserve existing poster
        $this->put("/master/film/{$f1->id_film}", [
            'id_genre' => $genre->id_genre,
            'judul_film' => 'Film Upload Base64 Rev',
            'durasi' => 115,
            'rating_usia' => 'R13+',
            'sinopsis' => 'Sinopsis baru',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertEquals($tinyPngBase64, $f1->fresh()->posterSrc());

        // 2. Upload via raw multipart file upload (poster_file)
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeFile = UploadedFile::fake()->createWithContent('poster-tes.png', $pngBytes);
        $this->post('/master/film', [
            'id_genre' => $genre->id_genre,
            'judul_film' => 'Film Upload Multipart',
            'durasi' => 120,
            'rating_usia' => 'SU',
            'sinopsis' => 'Tes multipart upload',
            'poster_file' => $fakeFile,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $f2 = MasterFilm::where('judul_film', 'Film Upload Multipart')->firstOrFail();
        $this->assertStringStartsWith('data:image/', (string) $f2->posterSrc());

        // 3. Long URL (> 300 chars) accepted cleanly
        $longUrl = 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?' . str_repeat('param=abcdef123456&', 20) . 'end=1';
        $this->assertGreaterThan(300, strlen($longUrl));
        $this->put("/master/film/{$f2->id_film}", [
            'id_genre' => $genre->id_genre,
            'judul_film' => 'Film Long URL',
            'durasi' => 120,
            'rating_usia' => 'SU',
            'sinopsis' => 'Tes long url',
            'poster_url' => $longUrl,
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertEquals($longUrl, $f2->fresh()->posterSrc());

        // Clean up
        $this->delete("/master/film/{$f1->id_film}")->assertRedirect();
        $this->delete("/master/film/{$f2->id_film}")->assertRedirect();
    }
}