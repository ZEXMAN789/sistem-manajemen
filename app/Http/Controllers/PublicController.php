<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kader;
use App\Models\ManagementStructure;
use App\Models\News;
use App\Models\OrganizationSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $setting = OrganizationSetting::current();
        $latestNews = News::published()
            ->orderByDesc('tanggal_publikasi')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $upcomingEvents = Event::published()
            ->whereIn('status', ['Akan Datang', 'Berlangsung'])
            ->orderBy('tanggal_kegiatan')
            ->take(3)
            ->get();

        $recentEvents = Event::published()
            ->orderByDesc('tanggal_kegiatan')
            ->take(4)
            ->get();

        $stats = [
            'komisariat' => Kader::distinct('komisariat')->count('komisariat'),
            'kader' => Kader::count(),
            'event' => Event::published()->count(),
            'berita' => News::published()->count(),
        ];

        $featuredStructures = ManagementStructure::active()
            ->where('periode', $setting->periode_aktif)
            ->orderBy('urutan')
            ->take(4)
            ->get();

        return view('public.home', compact(
            'setting',
            'latestNews',
            'upcomingEvents',
            'recentEvents',
            'stats',
            'featuredStructures'
        ));
    }

    public function profil(): View
    {
        $setting = OrganizationSetting::current();

        return view('public.profil', compact('setting'));
    }

    public function struktur(Request $request): View
    {
        $setting = OrganizationSetting::current();
        $periodes = ManagementStructure::active()
            ->select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        $selectedPeriode = $request->get('periode', $setting->periode_aktif ?: ($periodes->first() ?? '2025-2026'));

        $structures = ManagementStructure::active()
            ->where('periode', $selectedPeriode)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->groupBy('bidang');

        return view('public.struktur', compact('setting', 'periodes', 'selectedPeriode', 'structures'));
    }

    public function beritaIndex(Request $request): View
    {
        $query = News::published()
            ->orderByDesc('tanggal_publikasi')
            ->orderByDesc('id');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(9)->withQueryString();

        return view('public.berita.index', compact('news', 'search'));
    }

    public function beritaShow(string $slug): View
    {
        $article = News::published()->where('slug', $slug)->firstOrFail();

        $relatedNews = News::published()
            ->where('id', '!=', $article->id)
            ->orderByDesc('tanggal_publikasi')
            ->take(3)
            ->get();

        return view('public.berita.show', compact('article', 'relatedNews'));
    }

    public function agenda(Request $request): View
    {
        $status = $request->get('status');
        $search = $request->get('q');

        $query = Event::published()->orderByDesc('tanggal_kegiatan');

        if ($status && in_array($status, Event::STATUS_LIST, true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $events = $query->paginate(9)->withQueryString();

        return view('public.agenda', compact('events', 'status', 'search'));
    }

    public function kontak(): View
    {
        $setting = OrganizationSetting::current();

        return view('public.kontak', compact('setting'));
    }
}
