<?php

namespace App\Http\Controllers;

use App\Models\DetailTiket;
use App\Models\MasterBioskop;
use App\Models\MasterFilm;
use App\Models\MasterJadwalTayang;
use App\Models\MasterStudio;
use App\Models\TransaksiTiket;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendapatanLunas = (int) TransaksiTiket::where('status', 'Lunas')->sum('total_bayar');
        $tiketTerjual = DetailTiket::whereHas('transaksi', fn ($q) => $q->where('status', 'Lunas'))->count();
        $transaksiVip = TransaksiTiket::where('jenis_booking', 'VIP/Luxe')->where('status', '!=', 'Batal')->count();
        $transaksiPending = TransaksiTiket::where('status', 'Pending')->count();

        $totalBioskop = MasterBioskop::count();
        $totalStudio = MasterStudio::count();
        $totalFilm = MasterFilm::count();
        $totalJadwal = MasterJadwalTayang::count();

        $recentTransaksis = TransaksiTiket::with(['user', 'pembayaran.metode', 'detailTikets.jadwal.film', 'detailTikets.jadwal.studio.bioskop'])
            ->latest('tanggal_transaksi')
            ->take(6)
            ->get();

        // Top 5 schedules occupancy for RuangAdmin right-side progress card
        $topJadwals = MasterJadwalTayang::with(['film', 'studio.bioskop'])
            ->withCount(['detailTikets as terisi_count' => function ($q) {
                $q->whereHas('transaksi', fn ($t) => $t->whereIn('status', ['Pending', 'Lunas']));
            }])
            ->orderByDesc('terisi_count')
            ->take(5)
            ->get();

        // 7-day revenue Area Chart data
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $chartLabels[] = $d->format('d M');
            $chartData[] = (int) TransaksiTiket::where('status', 'Lunas')
                ->whereDate('tanggal_transaksi', $d->toDateString())
                ->sum('total_bayar');
        }

        return view('dashboard', compact(
            'pendapatanLunas',
            'tiketTerjual',
            'transaksiVip',
            'transaksiPending',
            'totalBioskop',
            'totalStudio',
            'totalFilm',
            'totalJadwal',
            'recentTransaksis',
            'topJadwals',
            'chartLabels',
            'chartData'
        ));
    }
}