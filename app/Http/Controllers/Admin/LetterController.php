<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Letter;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LetterController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('q');
        $jenis = $request->get('jenis_surat');
        $tanggalDari = $request->get('tanggal_dari');
        $tanggalSampai = $request->get('tanggal_sampai');

        $query = Letter::orderByDesc('tanggal_surat')->orderByDesc('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('perihal', 'like', "%{$search}%")
                    ->orWhere('asal_tujuan', 'like', "%{$search}%")
                    ->orWhere('kategori_surat', 'like', "%{$search}%");
            });
        }

        if ($jenis && in_array($jenis, ['masuk', 'keluar'], true)) {
            $query->where('jenis_surat', $jenis);
        }

        if ($tanggalDari) {
            $query->whereDate('tanggal_surat', '>=', $tanggalDari);
        }

        if ($tanggalSampai) {
            $query->whereDate('tanggal_surat', '<=', $tanggalSampai);
        }

        $letters = $query->paginate(12)->withQueryString();
        $totalMasuk = Letter::where('jenis_surat', 'masuk')->count();
        $totalKeluar = Letter::where('jenis_surat', 'keluar')->count();

        return view('admin.letters.index', compact(
            'letters',
            'search',
            'jenis',
            'tanggalDari',
            'tanggalSampai',
            'totalMasuk',
            'totalKeluar'
        ));
    }

    public function create(Request $request): View
    {
        $defaultJenis = in_array($request->get('jenis'), ['masuk', 'keluar'], true)
            ? $request->get('jenis')
            : 'masuk';

        return view('admin.letters.create', compact('defaultJenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLetter($request, true);

        if ($request->hasFile('dokumen')) {
            $file = $request->file('dokumen');
            $date = Carbon::parse($validated['tanggal_surat']);
            $folder = "arsip-surat/{$validated['jenis_surat']}/{$date->format('Y')}/{$date->format('m')}";
            $validated['file_path'] = $file->store($folder, 'public');
            $validated['file_original_name'] = $file->getClientOriginalName();
        }

        $validated['created_by'] = auth()->id();
        $letter = Letter::create($validated);

        ActivityLog::record(
            'Kesekretariatan',
            'create',
            "Mengarsipkan surat {$letter->jenis_surat} nomor {$letter->nomor_surat}"
        );

        return redirect()->route('admin.letters.index')
            ->with('success', 'Dokumen surat berhasil disimpan ke E-Arsip.');
    }

    public function edit(Letter $letter): View
    {
        return view('admin.letters.edit', compact('letter'));
    }

    public function update(Request $request, Letter $letter): RedirectResponse
    {
        $validated = $this->validateLetter($request, false);

        if ($request->hasFile('dokumen')) {
            if ($letter->file_path) {
                Storage::disk('public')->delete($letter->file_path);
            }
            $file = $request->file('dokumen');
            $date = Carbon::parse($validated['tanggal_surat']);
            $folder = "arsip-surat/{$validated['jenis_surat']}/{$date->format('Y')}/{$date->format('m')}";
            $validated['file_path'] = $file->store($folder, 'public');
            $validated['file_original_name'] = $file->getClientOriginalName();
        }

        $letter->update($validated);
        ActivityLog::record(
            'Kesekretariatan',
            'update',
            "Memperbarui arsip surat {$letter->jenis_surat} nomor {$letter->nomor_surat}"
        );

        return redirect()->route('admin.letters.index')
            ->with('success', 'Data arsip surat berhasil diperbarui.');
    }

    public function destroy(Letter $letter): RedirectResponse
    {
        $nomor = $letter->nomor_surat;
        if ($letter->file_path) {
            Storage::disk('public')->delete($letter->file_path);
        }

        $letter->delete();
        ActivityLog::record('Kesekretariatan', 'delete', "Menghapus arsip surat nomor {$nomor}");

        return redirect()->route('admin.letters.index')
            ->with('success', 'Arsip surat berhasil dihapus.');
    }

    public function download(Letter $letter): StreamedResponse|RedirectResponse
    {
        if (! $letter->file_path || ! Storage::disk('public')->exists($letter->file_path)) {
            return back()->with('error', 'File dokumen PDF tidak ditemukan di penyimpanan.');
        }

        $filename = $letter->file_original_name ?: ('surat-' . str_replace(['/', '\\'], '-', $letter->nomor_surat) . '.pdf');

        return Storage::disk('public')->download($letter->file_path, $filename);
    }

    private function validateLetter(Request $request, bool $requirePdf): array
    {
        return $request->validate([
            'jenis_surat' => ['required', Rule::in(['masuk', 'keluar'])],
            'nomor_surat' => ['required', 'string', 'max:255'],
            'tanggal_surat' => ['required', 'date'],
            'perihal' => ['required', 'string', 'max:255'],
            'asal_tujuan' => ['required', 'string', 'max:255'],
            'kategori_surat' => ['required', 'string', 'max:50'],
            'ringkasan' => ['nullable', 'string'],
            'dokumen' => [$requirePdf ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'dokumen.required' => 'Dokumen PDF surat wajib diunggah.',
            'dokumen.mimes' => 'File arsip harus berformat PDF.',
            'dokumen.max' => 'Ukuran maksimal file PDF adalah 5 MB.',
        ]);
    }
}
