<?php

namespace App\Http\Controllers;

use App\Models\DetailFnb;
use App\Models\DetailTiket;
use App\Models\MasterBioskop;
use App\Models\MasterFilm;
use App\Models\MasterFnb;
use App\Models\MasterJadwalTayang;
use App\Models\MasterKursi;
use App\Models\MasterMetodePembayaran;
use App\Models\MasterPromo;
use App\Models\Pembayaran;
use App\Models\TransaksiTiket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $jenis = $request->string('jenis')->toString();
        $status = $request->string('status')->toString();

        $query = TransaksiTiket::with([
            'user',
            'promo',
            'pembayaran.metode',
            'detailTikets.jadwal.film',
            'detailTikets.jadwal.studio.bioskop',
            'detailTikets.kursi',
            'detailFnbs.fnb',
        ])->latest('tanggal_transaksi');

        if (in_array($jenis, ['Regular', 'Macro XE', 'VIP/Luxe'], true)) {
            $query->where('jenis_booking', $jenis);
        }
        if (in_array($status, ['Pending', 'Lunas', 'Batal'], true)) {
            $query->where('status', $status);
        }

        $transaksis = $query->get();
        $metodes = MasterMetodePembayaran::orderBy('nama_metode')->get();

        return view('transaksi.index', compact('transaksis', 'metodes', 'jenis', 'status'));
    }

    public function createReguler(): View
    {
        return $this->renderBookingForm('Regular');
    }

    public function createVip(): View
    {
        return $this->renderBookingForm('VIP/Luxe');
    }

    private function renderBookingForm(string $defaultClass): View
    {
        $isVipOnly = $defaultClass === 'VIP/Luxe';
        $bioskops = MasterBioskop::orderBy('nama_bioskop')->get();

        $jadwalsQuery = MasterJadwalTayang::with([
            'film.genre',
            'studio' => fn ($q) => $q->with('bioskop')->withCount('kursis'),
            'hargaTiket',
        ])
            ->withCount(['detailTikets as terisi_count' => function ($q) {
                $q->whereHas('transaksi', fn ($t) => $t->whereIn('status', ['Pending', 'Lunas']));
            }])
            ->orderBy('tanggal')
            ->orderBy('jam_tayang');

        if ($isVipOnly) {
            $jadwalsQuery->whereHas('studio', fn ($q) => $q->where('jenis_studio', 'VIP/Luxe'));
        }

        $jadwals = $jadwalsQuery->get();

        // Daftar Film yang memiliki jadwal (Step 1: Pilih Film dulu!)
        $filmIds = $jadwals->pluck('id_film')->unique()->values();
        $films = MasterFilm::with('genre')
            ->whereIn('id_film', $filmIds)
            ->orderBy('judul_film')
            ->get();

        $fnbs = MasterFnb::where('stok', '>', 0)->orderBy('kategori')->orderBy('harga')->get();

        $today = now()->toDateString();
        $promos = MasterPromo::whereDate('periode_mulai', '<=', $today)
            ->whereDate('periode_selesai', '>=', $today)
            ->orderBy('kode_promo')
            ->get();

        $metodes = MasterMetodePembayaran::orderBy('nama_metode')->get();

        return view('transaksi.booking', compact(
            'defaultClass',
            'isVipOnly',
            'bioskops',
            'films',
            'jadwals',
            'fnbs',
            'promos',
            'metodes'
        ));
    }

    public function kursiByJadwal(MasterJadwalTayang $jadwal): JsonResponse
    {
        $jadwal->load(['film.genre', 'studio.bioskop', 'hargaTiket']);
        $takenIds = $jadwal->takenKursiIds();

        $kursis = MasterKursi::where('id_studio', $jadwal->id_studio)
            ->orderBy('baris')
            ->orderByRaw('LENGTH(nomor_kursi), nomor_kursi')
            ->get()
            ->map(fn ($k) => [
                'id_kursi' => $k->id_kursi,
                'baris' => $k->baris,
                'nomor_kursi' => $k->nomor_kursi,
                'terisi' => in_array($k->id_kursi, $takenIds, true),
            ]);

        return response()->json([
            'id_jadwal' => $jadwal->id_jadwal,
            'film' => $jadwal->film->judul_film,
            'genre' => $jadwal->film->genre->nama_genre,
            'durasi' => $jadwal->film->durasi,
            'rating_usia' => $jadwal->film->rating_usia,
            'poster' => $jadwal->film->posterSrc(),
            'bioskop' => $jadwal->studio->bioskop->nama_bioskop . ' (' . $jadwal->studio->bioskop->kota . ')',
            'studio' => $jadwal->studio->nama_studio,
            'jenis_studio' => $jadwal->studio->jenis_studio,
            'tanggal' => $jadwal->tanggal->format('d M Y'),
            'jam_tayang' => substr($jadwal->jam_tayang, 0, 5),
            'harga' => (int) $jadwal->hargaTiket->harga,
            'jenis_hari' => $jadwal->hargaTiket->jenis_hari,
            'kursis' => $kursis,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_jadwal' => ['required', 'exists:master_jadwal_tayang,id_jadwal'],
            'kursi_ids' => ['required', 'array', 'min:1'],
            'kursi_ids.*' => ['required', 'integer', 'exists:master_kursi,id_kursi'],
            'fnb' => ['nullable', 'array'],
            'fnb.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'nama_pelanggan' => ['required', 'string', 'max:120'],
            'no_hp_pelanggan' => ['nullable', 'string', 'max:30'],
            'id_promo' => ['nullable', 'exists:master_promo,id_promo'],
            'id_pembayaran' => ['required', 'exists:master_metode_pembayaran,id_pembayaran'],
            'status' => ['required', 'in:Pending,Lunas'],
            'uang_bayar' => ['nullable', 'integer', 'min:0'],
            'referensi_bayar' => ['nullable', 'string', 'max:80'],
            'tipe_vip' => ['nullable', 'string', 'max:40'],
            'layanan_vip' => ['nullable', 'array'],
            'layanan_vip.*' => ['string', 'max:60'],
        ], [
            'id_jadwal.required' => 'Pilih film dan jam tayang terlebih dahulu.',
            'kursi_ids.required' => 'Silakan pilih minimal 1 kursi pada denah studio.',
        ]);

        $jadwal = MasterJadwalTayang::with(['studio', 'hargaTiket'])->findOrFail($data['id_jadwal']);
        $kursiIds = array_values(array_unique(array_map('intval', $data['kursi_ids'])));

        // Validasi kursi benar-benar milik studio jadwal ini
        $validKursiCount = MasterKursi::where('id_studio', $jadwal->id_studio)
            ->whereIn('id_kursi', $kursiIds)
            ->count();

        if ($validKursiCount !== count($kursiIds)) {
            return back()->withErrors(['kursi_ids' => 'Terdapat kursi yang bukan milik studio jadwal terpilih.'])->withInput();
        }

        $jenisBooking = $jadwal->studio->jenis_studio; // Regular, Macro XE, atau VIP/Luxe
        $isVip = $jenisBooking === 'VIP/Luxe';

        try {
            $transaksi = DB::transaction(function () use ($request, $data, $jadwal, $kursiIds, $jenisBooking, $isVip) {
                $takenIds = $jadwal->takenKursiIds();
                $bentrok = array_intersect($kursiIds, $takenIds);

                if (! empty($bentrok)) {
                    $kodeBentrok = MasterKursi::whereIn('id_kursi', $bentrok)->pluck('nomor_kursi')->implode(', ');
                    throw new \RuntimeException("Kursi {$kodeBentrok} pada {$jadwal->studio->nama_studio} sudah terisi. Pilih kursi lain.");
                }

                // 1. Hitung Subtotal Tiket
                $hargaSatuan = (int) $jadwal->hargaTiket->harga;
                $subtotalTiket = $hargaSatuan * count($kursiIds);

                // 2. Hitung Subtotal F&B (Opsional)
                $fnbItems = [];
                $subtotalFnb = 0;
                $requestedFnb = $data['fnb'] ?? [];
                if (! empty($requestedFnb)) {
                    $dbFnbs = MasterFnb::whereIn('id_fnb', array_keys($requestedFnb))->lockForUpdate()->get()->keyBy('id_fnb');
                    foreach ($requestedFnb as $fnbId => $qty) {
                        $qty = (int) $qty;
                        if ($qty > 0 && isset($dbFnbs[$fnbId])) {
                            $item = $dbFnbs[$fnbId];
                            if ($item->stok < $qty) {
                                throw new \RuntimeException("Stok {$item->nama_item} hanya tersisa {$item->stok}.");
                            }
                            $sub = $item->harga * $qty;
                            $subtotalFnb += $sub;
                            $fnbItems[] = [
                                'model' => $item,
                                'qty' => $qty,
                                'harga_satuan' => $item->harga,
                                'subtotal' => $sub,
                            ];
                        }
                    }
                }

                // 3. Hitung Diskon Promo (%) & Total Bayar
                $subtotal = $subtotalTiket + $subtotalFnb;
                $persenDiskon = 0;
                $idPromo = null;
                if (! empty($data['id_promo'])) {
                    $promo = MasterPromo::find($data['id_promo']);
                    if ($promo && $promo->isAktif()) {
                        $idPromo = $promo->id_promo;
                        $persenDiskon = (int) $promo->diskon;
                    }
                }

                $nominalDiskon = (int) round($subtotal * ($persenDiskon / 100));
                $totalBayar = max(0, $subtotal - $nominalDiskon);

                $uangBayar = (int) ($data['uang_bayar'] ?? 0);
                if ($data['status'] === 'Lunas' && $uangBayar < $totalBayar) {
                    $uangBayar = $totalBayar;
                }
                $kembalian = max(0, $uangBayar - $totalBayar);

                $prefix = $isVip ? 'VIP' : ($jenisBooking === 'Macro XE' ? 'MXE' : 'CNP');
                $kode = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

                $layananVip = null;
                if ($isVip && ! empty($data['layanan_vip'])) {
                    $layananVip = implode(', ', $data['layanan_vip']);
                }

                $transaksi = TransaksiTiket::create([
                    'kode_transaksi' => $kode,
                    'id_user' => $request->user()->id_user,
                    'id_promo' => $idPromo,
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'no_hp_pelanggan' => $data['no_hp_pelanggan'] ?? null,
                    'tanggal_transaksi' => now(),
                    'jenis_booking' => $jenisBooking,
                    'tipe_vip' => $isVip ? ($data['tipe_vip'] ?? 'Per Kursi VIP/Luxe') : null,
                    'layanan_vip' => $layananVip,
                    'subtotal_tiket' => $subtotalTiket,
                    'subtotal_fnb' => $subtotalFnb,
                    'subtotal' => $subtotal,
                    'persen_diskon' => $persenDiskon,
                    'nominal_diskon' => $nominalDiskon,
                    'total_bayar' => $totalBayar,
                    'uang_bayar' => $uangBayar,
                    'kembalian' => $kembalian,
                    'status' => $data['status'],
                ]);

                foreach ($kursiIds as $kid) {
                    DetailTiket::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_jadwal' => $jadwal->id_jadwal,
                        'id_kursi' => $kid,
                        'harga_tiket' => $hargaSatuan,
                    ]);
                }

                foreach ($fnbItems as $fi) {
                    DetailFnb::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_fnb' => $fi['model']->id_fnb,
                        'qty' => $fi['qty'],
                        'harga_satuan' => $fi['harga_satuan'],
                        'subtotal' => $fi['subtotal'],
                    ]);
                    $fi['model']->decrement('stok', $fi['qty']);
                }

                Pembayaran::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_pembayaran' => $data['id_pembayaran'],
                    'jumlah_bayar' => $totalBayar,
                    'tanggal_bayar' => $data['status'] === 'Lunas' ? now() : null,
                    'referensi_bayar' => ($data['referensi_bayar'] ?? null) ?: ('PAY-' . strtoupper(Str::random(6))),
                    'status_bayar' => $data['status'],
                ]);

                return $transaksi;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['kursi_ids' => $e->getMessage()])->withInput();
        }

        return redirect()->route('transaksi.struk', $transaksi)
            ->with('success', "Transaksi {$transaksi->kode_transaksi} berhasil diproses! Tiket siap dicetak.");
    }

    public function update(Request $request, TransaksiTiket $transaksi): RedirectResponse
    {
        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:120'],
            'no_hp_pelanggan' => ['nullable', 'string', 'max:30'],
            'id_pembayaran' => ['required', 'exists:master_metode_pembayaran,id_pembayaran'],
            'referensi_bayar' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:Pending,Lunas,Batal'],
        ]);

        try {
            DB::transaction(function () use ($transaksi, $data) {
                $transaksi->load(['detailTikets.kursi', 'detailFnbs.fnb', 'pembayaran']);
                $oldStatus = $transaksi->status;
                $newStatus = $data['status'];

                // Jika berubah dari Aktif (Pending/Lunas) -> Batal: kembalikan stok F&B
                if ($oldStatus !== 'Batal' && $newStatus === 'Batal') {
                    foreach ($transaksi->detailFnbs as $df) {
                        if ($df->fnb) {
                            $df->fnb->increment('stok', $df->qty);
                        }
                    }
                }

                // Jika diaktifkan kembali dari Batal -> Pending/Lunas: cek bentrok kursi & stok F&B
                if ($oldStatus === 'Batal' && $newStatus !== 'Batal') {
                    $jadwalIds = $transaksi->detailTikets->pluck('id_jadwal')->unique();
                    foreach ($jadwalIds as $jid) {
                        $kursiTrx = $transaksi->detailTikets->where('id_jadwal', $jid)->pluck('id_kursi')->all();
                        $bentrokIds = DetailTiket::where('id_jadwal', $jid)
                            ->whereIn('id_kursi', $kursiTrx)
                            ->where('id_transaksi', '!=', $transaksi->id_transaksi)
                            ->whereHas('transaksi', fn ($q) => $q->whereIn('status', ['Pending', 'Lunas']))
                            ->pluck('id_kursi')
                            ->all();

                        if (! empty($bentrokIds)) {
                            $kodeKursi = MasterKursi::whereIn('id_kursi', $bentrokIds)->pluck('nomor_kursi')->implode(', ');
                            throw new \RuntimeException("Transaksi tidak dapat diaktifkan kembali karena kursi {$kodeKursi} sudah dipesan pelanggan lain.");
                        }
                    }

                    foreach ($transaksi->detailFnbs as $df) {
                        if ($df->fnb) {
                            if ($df->fnb->stok < $df->qty) {
                                throw new \RuntimeException("Stok {$df->fnb->nama_item} tidak mencukupi (sisa {$df->fnb->stok}) untuk mengaktifkan kembali transaksi ini.");
                            }
                            $df->fnb->decrement('stok', $df->qty);
                        }
                    }
                }

                $uangBayar = (int) $transaksi->uang_bayar;
                $kembalian = (int) $transaksi->kembalian;
                if ($newStatus === 'Lunas' && $uangBayar < $transaksi->total_bayar) {
                    $uangBayar = (int) $transaksi->total_bayar;
                    $kembalian = 0;
                }

                $transaksi->update([
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'no_hp_pelanggan' => $data['no_hp_pelanggan'] ?? null,
                    'status' => $newStatus,
                    'uang_bayar' => $uangBayar,
                    'kembalian' => $kembalian,
                ]);

                $transaksi->pembayaran()->updateOrCreate(
                    ['id_transaksi' => $transaksi->id_transaksi],
                    [
                        'id_pembayaran' => $data['id_pembayaran'],
                        'jumlah_bayar' => $transaksi->total_bayar,
                        'referensi_bayar' => ($data['referensi_bayar'] ?? null) ?: ($transaksi->pembayaran?->referensi_bayar ?? ('PAY-' . strtoupper(Str::random(6)))),
                        'status_bayar' => $newStatus,
                        'tanggal_bayar' => $newStatus === 'Lunas' ? ($transaksi->pembayaran?->tanggal_bayar ?? now()) : null,
                    ]
                );
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', "Transaksi {$transaksi->kode_transaksi} berhasil diperbarui.");
    }

    public function destroy(TransaksiTiket $transaksi): RedirectResponse
    {
        $kode = $transaksi->kode_transaksi;

        DB::transaction(function () use ($transaksi) {
            $transaksi->load('detailFnbs.fnb');
            if ($transaksi->status !== 'Batal') {
                foreach ($transaksi->detailFnbs as $df) {
                    if ($df->fnb) {
                        $df->fnb->increment('stok', $df->qty);
                    }
                }
            }
            $transaksi->delete();
        });

        return back()->with('success', "Transaksi {$kode} berhasil dihapus, kursi & stok F&B telah dikembalikan.");
    }

    public function struk(TransaksiTiket $transaksi): View
    {
        $transaksi->load([
            'user',
            'promo',
            'pembayaran.metode',
            'detailTikets.jadwal.film.genre',
            'detailTikets.jadwal.studio.bioskop',
            'detailTikets.kursi',
            'detailFnbs.fnb',
        ]);

        return view('transaksi.struk', compact('transaksi'));
    }
}