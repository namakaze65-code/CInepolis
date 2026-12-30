<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. MASTER_BIOSKOP
        Schema::create('master_bioskop', function (Blueprint $table) {
            $table->id('id_bioskop');
            $table->string('nama_bioskop', 120);
            $table->string('alamat', 255);
            $table->string('kota', 80);
            $table->timestamps();
        });

        // 2. MASTER_GENRE
        Schema::create('master_genre', function (Blueprint $table) {
            $table->id('id_genre');
            $table->string('nama_genre', 80)->unique();
            $table->timestamps();
        });

        // 3. MASTER_STUDIO (Kelas Cinépolis: Regular, Macro XE, VIP/Luxe)
        Schema::create('master_studio', function (Blueprint $table) {
            $table->id('id_studio');
            $table->foreignId('id_bioskop')->constrained('master_bioskop', 'id_bioskop')->restrictOnDelete();
            $table->string('nama_studio', 80);
            $table->unsignedSmallInteger('kapasitas')->default(40);
            $table->string('jenis_studio', 30)->default('Regular'); // Regular, Macro XE, VIP/Luxe
            $table->timestamps();
        });

        // 4. MASTER_KURSI
        Schema::create('master_kursi', function (Blueprint $table) {
            $table->id('id_kursi');
            $table->foreignId('id_studio')->constrained('master_studio', 'id_studio')->cascadeOnDelete();
            $table->string('baris', 5);
            $table->string('nomor_kursi', 10);
            $table->timestamps();

            $table->unique(['id_studio', 'nomor_kursi']);
        });

        // 5. MASTER_FILM (Rating Usia Cinépolis: SU, R13+, D17+, 21+)
        Schema::create('master_film', function (Blueprint $table) {
            $table->id('id_film');
            $table->foreignId('id_genre')->constrained('master_genre', 'id_genre')->restrictOnDelete();
            $table->string('judul_film', 150);
            $table->unsignedSmallInteger('durasi')->default(120);
            $table->string('rating_usia', 12)->default('R13+');
            $table->text('sinopsis');
            $table->string('poster', 255)->nullable();
            $table->timestamps();
        });

        // 6. MASTER_HARGA_TIKET
        Schema::create('master_harga_tiket', function (Blueprint $table) {
            $table->id('id_harga');
            $table->string('jenis_hari', 20)->default('Weekday'); // Weekday, Weekend, Holiday
            $table->string('jenis_studio', 30)->default('Regular'); // Regular, Macro XE, VIP/Luxe
            $table->unsignedInteger('harga');
            $table->timestamps();
        });

        // 7. MASTER_JADWAL_TAYANG
        Schema::create('master_jadwal_tayang', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_film')->constrained('master_film', 'id_film')->restrictOnDelete();
            $table->foreignId('id_studio')->constrained('master_studio', 'id_studio')->restrictOnDelete();
            $table->foreignId('id_harga')->constrained('master_harga_tiket', 'id_harga')->restrictOnDelete();
            $table->date('tanggal');
            $table->time('jam_tayang');
            $table->timestamps();
        });

        // 8. MASTER_METODE_PEMBAYARAN
        Schema::create('master_metode_pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->string('nama_metode', 80)->unique();
            $table->timestamps();
        });

        // 9. MASTER_USER
        Schema::create('master_user', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama', 120);
            $table->string('username', 60)->unique();
            $table->string('password');
            $table->string('role', 30)->default('Admin');
            $table->rememberToken();
            $table->timestamps();
        });

        // 10. MASTER_PROMO
        Schema::create('master_promo', function (Blueprint $table) {
            $table->id('id_promo');
            $table->string('kode_promo', 40)->unique();
            $table->unsignedTinyInteger('diskon'); // Persen (%)
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->timestamps();
        });

        // 11. MASTER_FNB (Concession: Popcorn, Minuman, Paket Combo)
        Schema::create('master_fnb', function (Blueprint $table) {
            $table->id('id_fnb');
            $table->string('nama_item', 120);
            $table->string('kategori', 40)->default('Paket Combo'); // Paket Combo, Popcorn, Minuman, Snack
            $table->unsignedInteger('harga');
            $table->unsignedInteger('stok')->default(50);
            $table->string('deskripsi', 255)->nullable();
            $table->timestamps();
        });

        // 12. TRANSAKSI_TIKET
        Schema::create('transaksi_tiket', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->string('kode_transaksi', 40)->unique();
            $table->foreignId('id_user')->constrained('master_user', 'id_user')->restrictOnDelete();
            $table->foreignId('id_promo')->nullable()->constrained('master_promo', 'id_promo')->nullOnDelete();
            $table->string('nama_pelanggan', 120);
            $table->string('no_hp_pelanggan', 30)->nullable();
            $table->dateTime('tanggal_transaksi');
            $table->string('jenis_booking', 30)->default('Regular'); // Regular, Macro XE, VIP/Luxe
            $table->string('tipe_vip', 40)->nullable();
            $table->string('layanan_vip', 255)->nullable();
            $table->unsignedInteger('subtotal_tiket')->default(0);
            $table->unsignedInteger('subtotal_fnb')->default(0);
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedTinyInteger('persen_diskon')->default(0);
            $table->unsignedInteger('nominal_diskon')->default(0);
            $table->unsignedInteger('total_bayar')->default(0);
            $table->unsignedInteger('uang_bayar')->default(0);
            $table->unsignedInteger('kembalian')->default(0);
            $table->string('status', 20)->default('Lunas'); // Pending, Lunas, Batal
            $table->timestamps();
        });

        // 13. DETAIL_TIKET (transaction_seats)
        Schema::create('detail_tiket', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_transaksi')->constrained('transaksi_tiket', 'id_transaksi')->cascadeOnDelete();
            $table->foreignId('id_jadwal')->constrained('master_jadwal_tayang', 'id_jadwal')->restrictOnDelete();
            $table->foreignId('id_kursi')->constrained('master_kursi', 'id_kursi')->restrictOnDelete();
            $table->unsignedInteger('harga_tiket');
            $table->timestamps();
        });

        // 14. DETAIL_FNB (transaction_fnb)
        Schema::create('detail_fnb', function (Blueprint $table) {
            $table->id('id_detail_fnb');
            $table->foreignId('id_transaksi')->constrained('transaksi_tiket', 'id_transaksi')->cascadeOnDelete();
            $table->foreignId('id_fnb')->constrained('master_fnb', 'id_fnb')->restrictOnDelete();
            $table->unsignedSmallInteger('qty');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        // 15. PEMBAYARAN
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_bayar');
            $table->foreignId('id_transaksi')->constrained('transaksi_tiket', 'id_transaksi')->cascadeOnDelete();
            $table->foreignId('id_pembayaran')->constrained('master_metode_pembayaran', 'id_pembayaran')->restrictOnDelete();
            $table->unsignedInteger('jumlah_bayar');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->string('referensi_bayar', 80)->nullable();
            $table->string('status_bayar', 20)->default('Lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_fnb');
        Schema::dropIfExists('detail_tiket');
        Schema::dropIfExists('transaksi_tiket');
        Schema::dropIfExists('master_fnb');
        Schema::dropIfExists('master_promo');
        Schema::dropIfExists('master_user');
        Schema::dropIfExists('master_metode_pembayaran');
        Schema::dropIfExists('master_jadwal_tayang');
        Schema::dropIfExists('master_harga_tiket');
        Schema::dropIfExists('master_film');
        Schema::dropIfExists('master_kursi');
        Schema::dropIfExists('master_studio');
        Schema::dropIfExists('master_genre');
        Schema::dropIfExists('master_bioskop');
    }
};