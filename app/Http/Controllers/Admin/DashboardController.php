<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\FinancialTransaction;
use App\Models\Kader;
use App\Models\Letter;
use App\Models\ManagementStructure;
use App\Models\News;
use App\Models\OrganizationSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalKader = Kader::count();
        $totalSuratMasuk = Letter::where('jenis_surat', 'masuk')->count();
        $totalSuratKeluar = Letter::where('jenis_surat', 'keluar')->count();

        $totalPemasukan = (float) FinancialTransaction::pemasukan()->sum('nominal');
        $totalPengeluaran = (float) FinancialTransaction::pengeluaran()->sum('nominal');
        $saldoOrganisasi = $totalPemasukan - $totalPengeluaran;

        $totalBerita = News::count();
        $totalEvent = Event::count();
        $totalPengurus = ManagementStructure::active()->count();

        // Grafik keuangan 6 bulan terakhir
        $chartLabels = [];
        $chartPemasukan = [];
        $chartPengeluaran = [];

        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);
        $monthlyTransactions = FinancialTransaction::where('tanggal_transaksi', '>=', $startMonth->toDateString())->get();

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $monthKey = $month->format('Y-m');
            $chartLabels[] = $month->translatedFormat('M Y');

            $monthItems = $monthlyTransactions->filter(fn ($t) => $t->tanggal_transaksi->format('Y-m') === $monthKey);
            $chartPemasukan[] = (float) $monthItems->where('jenis_transaksi', 'pemasukan')->sum('nominal');
            $chartPengeluaran[] = (float) $monthItems->where('jenis_transaksi', 'pengeluaran')->sum('nominal');
        }

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        $upcomingEvents = Event::upcoming()->take(4)->get();

        $kaderPerKomisariat = Kader::select('komisariat', DB::raw('count(*) as total'))
            ->groupBy('komisariat')
            ->orderByDesc('total')
            ->get();

        $kaderPerJenjang = Kader::select('jenjang_kaderisasi', DB::raw('count(*) as total'))
            ->groupBy('jenjang_kaderisasi')
            ->get()
            ->pluck('total', 'jenjang_kaderisasi');

        $setting = OrganizationSetting::current();

        return view('admin.dashboard', compact(
            'totalKader',
            'totalSuratMasuk',
            'totalSuratKeluar',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoOrganisasi',
            'totalBerita',
            'totalEvent',
            'totalPengurus',
            'chartLabels',
            'chartPemasukan',
            'chartPengeluaran',
            'recentActivities',
            'upcomingEvents',
            'kaderPerKomisariat',
            'kaderPerJenjang',
            'setting'
        ));
    }
}
