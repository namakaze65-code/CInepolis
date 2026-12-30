<?php

namespace App\Http\Controllers;

use App\Models\MasterBioskop;
use App\Models\TransaksiTiket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $tanggalMulai = Carbon::parse($request->input('tanggal_mulai', now()->startOfMonth()->toDateString()))->toDateString();
        } catch (\Throwable) {
            $tanggalMulai = now()->startOfMonth()->toDateString();
        }

        try {
            $tanggalSelesai = Carbon::parse($request->input('tanggal_selesai', now()->endOfMonth()->toDateString()))->toDateString();
        } catch (\Throwable) {
            $tanggalSelesai = now()->endOfMonth()->toDateString();
        }

        if ($tanggalMulai > $tanggalSelesai) {
            [$tanggalMulai, $tanggalSelesai] = [$tanggalSelesai, $tanggalMulai];
        }

        $idBioskop = $request->integer('id_bioskop') ?: null;
        $jenisBooking = $request->string('jenis_booking')->toString();
        $status = $request->string('status', 'Lunas')->toString();

        $query = TransaksiTiket::with([
            'user',
            'promo',
            'pembayaran.metode',
            'detailTikets.jadwal.film',
            'detailTikets.jadwal.studio.bioskop',
            'detailTikets.kursi',
            'detailFnbs.fnb',
        ])
            ->whereDate('tanggal_transaksi', '>=', $tanggalMulai)
            ->whereDate('tanggal_transaksi', '<=', $tanggalSelesai)
            ->orderByDesc('tanggal_transaksi');

        if ($idBioskop) {
            $query->whereHas('detailTikets.jadwal.studio', fn ($q) => $q->where('id_bioskop', $idBioskop));
        }

        if (in_array($jenisBooking, ['Regular', 'Macro XE', 'VIP/Luxe'], true)) {
            $query->where('jenis_booking', $jenisBooking);
        }

        if (in_array($status, ['Pending', 'Lunas', 'Batal'], true)) {
            $query->where('status', $status);
        }

        $transaksis = $query->get();
        $bioskops = MasterBioskop::orderBy('nama_bioskop')->get();

        $rekap = [
            'total_transaksi' => $transaksis->count(),
            'total_tiket' => $transaksis->sum(fn ($t) => $t->detailTikets->count()),
            'total_fnb' => $transaksis->sum('subtotal_fnb'),
            'total_subtotal' => $transaksis->sum('subtotal'),
            'total_diskon' => $transaksis->sum('nominal_diskon'),
            'total_pendapatan' => $transaksis->sum('total_bayar'),
            'total_vip' => $transaksis->where('jenis_booking', 'VIP/Luxe')->count(),
            'total_reguler' => $transaksis->whereIn('jenis_booking', ['Regular', 'Macro XE'])->count(),
        ];

        return view('laporan.index', compact(
            'transaksis',
            'bioskops',
            'tanggalMulai',
            'tanggalSelesai',
            'idBioskop',
            'jenisBooking',
            'status',
            'rekap'
        ));
    }
}