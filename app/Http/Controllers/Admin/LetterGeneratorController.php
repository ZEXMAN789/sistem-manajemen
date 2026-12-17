<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GeneratedLetter;
use App\Models\Letter;
use App\Models\OrganizationSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LetterGeneratorController extends Controller
{
    public function index(): View
    {
        $generatedLetters = GeneratedLetter::latest()->paginate(12);

        return view('admin.letter-generator.index', compact('generatedLetters'));
    }

    public function create(Request $request): View
    {
        $setting = OrganizationSetting::current();
        $template = $request->get('template', 'undangan');
        if (! array_key_exists($template, GeneratedLetter::TEMPLATES)) {
            $template = 'undangan';
        }

        $nextNumber = sprintf('%03d/PC-XIII/V-02/A-I/%s/%s', GeneratedLetter::count() + 47, $this->romanMonth((int) date('n')), date('Y'));

        return view('admin.letter-generator.create', compact('setting', 'template', 'nextNumber'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_template' => ['required', Rule::in(array_keys(GeneratedLetter::TEMPLATES))],
            'nomor_surat' => ['required', 'string', 'max:255'],
            'lampiran' => ['required', 'string', 'max:100'],
            'perihal' => ['required', 'string', 'max:255'],
            'tanggal_surat' => ['required', 'date'],
            'tempat_surat' => ['required', 'string', 'max:100'],
            'tujuan_surat' => ['required', 'string', 'max:255'],
            'alamat_tujuan' => ['nullable', 'string', 'max:255'],
            'isi_surat' => ['required', 'string'],
            'nama_penandatangan_1' => ['required', 'string', 'max:255'],
            'jabatan_penandatangan_1' => ['required', 'string', 'max:255'],
            'nama_penandatangan_2' => ['nullable', 'string', 'max:255'],
            'jabatan_penandatangan_2' => ['nullable', 'string', 'max:255'],
            'detail_tambahan' => ['nullable', 'array'],
        ]);

        $validated['created_by'] = auth()->id();
        $generated = GeneratedLetter::create($validated);

        if ($request->boolean('simpan_ke_arsip')) {
            $setting = OrganizationSetting::current();
            $pdf = Pdf::loadView('admin.letter-generator.pdf', [
                'letter' => $generated,
                'setting' => $setting,
            ])->setPaper('a4', 'portrait');

            $date = Carbon::parse($generated->tanggal_surat);
            $safeNomor = preg_replace('/[^A-Za-z0-9\-_]/', '-', $generated->nomor_surat);
            $filePath = "arsip-surat/keluar/{$date->format('Y')}/{$date->format('m')}/{$safeNomor}-{$generated->id}.pdf";
            Storage::disk('public')->put($filePath, $pdf->output());

            $archivedLetter = Letter::create([
                'jenis_surat' => 'keluar',
                'nomor_surat' => $generated->nomor_surat,
                'tanggal_surat' => $generated->tanggal_surat,
                'perihal' => $generated->perihal,
                'asal_tujuan' => $generated->tujuan_surat,
                'kategori_surat' => GeneratedLetter::TEMPLATES[$generated->jenis_template] ?? 'Umum',
                'ringkasan' => 'Surat otomatis hasil Generator Surat Resmi PMII.',
                'file_path' => $filePath,
                'file_original_name' => "{$safeNomor}.pdf",
                'created_by' => auth()->id(),
            ]);

            $generated->update(['letter_id' => $archivedLetter->id]);
        }

        ActivityLog::record(
            'Generator Surat',
            'generate',
            "Membuat {$generated->templateLabel()} nomor {$generated->nomor_surat}"
        );

        return redirect()->route('admin.letter-generator.show', $generated)
            ->with('success', 'Surat resmi berhasil dibuat dan siap dicetak atau diunduh sebagai PDF.');
    }

    public function show(GeneratedLetter $letterGenerator): View
    {
        $setting = OrganizationSetting::current();

        return view('admin.letter-generator.show', [
            'letter' => $letterGenerator,
            'setting' => $setting,
        ]);
    }

    public function pdf(GeneratedLetter $letterGenerator): Response
    {
        $setting = OrganizationSetting::current();
        $pdf = Pdf::loadView('admin.letter-generator.pdf', [
            'letter' => $letterGenerator,
            'setting' => $setting,
        ])->setPaper('a4', 'portrait');

        $safeNomor = preg_replace('/[^A-Za-z0-9\-_]/', '-', $letterGenerator->nomor_surat);

        return $pdf->download("surat-pmii-{$safeNomor}.pdf");
    }

    public function destroy(GeneratedLetter $letterGenerator): RedirectResponse
    {
        $nomor = $letterGenerator->nomor_surat;
        $letterGenerator->delete();
        ActivityLog::record('Generator Surat', 'delete', "Menghapus riwayat surat nomor {$nomor}");

        return redirect()->route('admin.letter-generator.index')
            ->with('success', 'Riwayat surat berhasil dihapus.');
    }

    private function romanMonth(int $month): string
    {
        $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];

        return $map[$month] ?? 'I';
    }
}
