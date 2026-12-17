<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Kader;
use App\Models\KaderisasiHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KaderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('q');
        $komisariat = $request->get('komisariat');
        $fakultas = $request->get('fakultas');
        $jenjang = $request->get('jenjang');

        $query = Kader::with('histories')->orderBy('nama_lengkap');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nomor_telepon', 'like', "%{$search}%")
                    ->orWhere('asal_universitas', 'like', "%{$search}%");
            });
        }

        if ($komisariat) {
            $query->where('komisariat', $komisariat);
        }

        if ($fakultas) {
            $query->where('fakultas', $fakultas);
        }

        if ($jenjang) {
            $query->where('jenjang_kaderisasi', $jenjang);
        }

        $kaders = $query->paginate(12)->withQueryString();
        $komisariatList = Kader::select('komisariat')->distinct()->orderBy('komisariat')->pluck('komisariat');
        $fakultasList = Kader::select('fakultas')->distinct()->orderBy('fakultas')->pluck('fakultas');

        return view('admin.kaders.index', compact(
            'kaders',
            'search',
            'komisariat',
            'fakultas',
            'jenjang',
            'komisariatList',
            'fakultasList'
        ));
    }

    public function create(): View
    {
        return view('admin.kaders.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateKader($request);

        DB::transaction(function () use ($request, $validated) {
            if ($request->hasFile('foto')) {
                $validated['foto_path'] = $request->file('foto')->store('kaders', 'public');
            }

            $validated['created_by'] = auth()->id();
            $kader = Kader::create($validated);

            $this->syncHistories($kader, $request);
            ActivityLog::record('Kader', 'create', "Menambahkan kader {$kader->nama_lengkap} ({$kader->nim})");
        });

        return redirect()->route('admin.kaders.index')
            ->with('success', 'Data kader berhasil ditambahkan.');
    }

    public function show(Kader $kader): View
    {
        $kader->load('histories');

        return view('admin.kaders.show', compact('kader'));
    }

    public function edit(Kader $kader): View
    {
        $kader->load('histories');

        return view('admin.kaders.edit', compact('kader'));
    }

    public function update(Request $request, Kader $kader): RedirectResponse
    {
        $validated = $this->validateKader($request, $kader->id);

        DB::transaction(function () use ($request, $kader, $validated) {
            if ($request->hasFile('foto')) {
                if ($kader->foto_path) {
                    Storage::disk('public')->delete($kader->foto_path);
                }
                $validated['foto_path'] = $request->file('foto')->store('kaders', 'public');
            }

            $kader->update($validated);
            $this->syncHistories($kader, $request);
            ActivityLog::record('Kader', 'update', "Memperbarui data kader {$kader->nama_lengkap} ({$kader->nim})");
        });

        return redirect()->route('admin.kaders.show', $kader)
            ->with('success', 'Data kader berhasil diperbarui.');
    }

    public function destroy(Kader $kader): RedirectResponse
    {
        $nama = $kader->nama_lengkap;
        $nim = $kader->nim;

        if ($kader->foto_path) {
            Storage::disk('public')->delete($kader->foto_path);
        }

        $kader->delete();
        ActivityLog::record('Kader', 'delete', "Menghapus data kader {$nama} ({$nim})");

        return redirect()->route('admin.kaders.index')
            ->with('success', 'Data kader berhasil dihapus.');
    }

    private function validateKader(Request $request, ?int $kaderId = null): array
    {
        return $request->validate([
            'nim' => ['required', 'string', 'max:50', Rule::unique('kaders', 'nim')->ignore($kaderId)],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'nomor_telepon' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'asal_universitas' => ['required', 'string', 'max:255'],
            'fakultas' => ['required', 'string', 'max:255'],
            'komisariat' => ['required', 'string', 'max:255'],
            'jenjang_kaderisasi' => ['required', Rule::in(Kader::JENJANG_OPTIONS)],
            'tahun_masuk' => ['required', 'integer', 'min:1990', 'max:2100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function syncHistories(Kader $kader, Request $request): void
    {
        $historyInputs = $request->input('histories', []);

        foreach (KaderisasiHistory::JENJANG_LEVELS as $jenjang) {
            $data = $historyInputs[$jenjang] ?? [];
            $status = ($data['status'] ?? 'Belum') === 'Lulus' ? 'Lulus' : 'Belum';

            KaderisasiHistory::updateOrCreate(
                ['kader_id' => $kader->id, 'jenjang' => $jenjang],
                [
                    'status' => $status,
                    'tahun_pelaksanaan' => $data['tahun_pelaksanaan'] ?? null,
                    'lokasi_pelaksanaan' => $data['lokasi_pelaksanaan'] ?? null,
                    'penyelenggara' => $data['penyelenggara'] ?? null,
                    'nomor_sertifikat' => $data['nomor_sertifikat'] ?? null,
                ]
            );
        }
    }
}
