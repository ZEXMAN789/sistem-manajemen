<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Kader;
use App\Models\ManagementStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StructureController extends Controller
{
    public function index(Request $request): View
    {
        $periode = $request->get('periode');
        $search = $request->get('q');

        $query = ManagementStructure::with('kader')
            ->orderByDesc('periode')
            ->orderBy('urutan')
            ->orderBy('id');

        if ($periode) {
            $query->where('periode', $periode);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pengurus', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('bidang', 'like', "%{$search}%");
            });
        }

        $structures = $query->paginate(15)->withQueryString();
        $periodes = ManagementStructure::select('periode')->distinct()->orderByDesc('periode')->pluck('periode');

        return view('admin.structures.index', compact('structures', 'periodes', 'periode', 'search'));
    }

    public function create(): View
    {
        $kaders = Kader::orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'nim']);

        return view('admin.structures.create', compact('kaders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStructure($request);

        if ($request->hasFile('foto')) {
            $validated['foto_path'] = $request->file('foto')->store('structures', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['created_by'] = auth()->id();

        $structure = ManagementStructure::create($validated);
        ActivityLog::record('Struktur Organisasi', 'create', "Menambahkan pengurus {$structure->nama_pengurus} ({$structure->jabatan})");

        return redirect()->route('admin.structures.index')
            ->with('success', 'Data pengurus berhasil ditambahkan ke struktur organisasi.');
    }

    public function edit(ManagementStructure $structure): View
    {
        $kaders = Kader::orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'nim']);

        return view('admin.structures.edit', compact('structure', 'kaders'));
    }

    public function update(Request $request, ManagementStructure $structure): RedirectResponse
    {
        $validated = $this->validateStructure($request);

        if ($request->hasFile('foto')) {
            if ($structure->foto_path) {
                Storage::disk('public')->delete($structure->foto_path);
            }
            $validated['foto_path'] = $request->file('foto')->store('structures', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $structure->update($validated);
        ActivityLog::record('Struktur Organisasi', 'update', "Memperbarui pengurus {$structure->nama_pengurus} ({$structure->jabatan})");

        return redirect()->route('admin.structures.index')
            ->with('success', 'Data struktur pengurus berhasil diperbarui.');
    }

    public function destroy(ManagementStructure $structure): RedirectResponse
    {
        $nama = $structure->nama_pengurus;
        if ($structure->foto_path) {
            Storage::disk('public')->delete($structure->foto_path);
        }

        $structure->delete();
        ActivityLog::record('Struktur Organisasi', 'delete', "Menghapus pengurus {$nama} dari struktur organisasi");

        return redirect()->route('admin.structures.index')
            ->with('success', 'Data pengurus berhasil dihapus.');
    }

    private function validateStructure(Request $request): array
    {
        return $request->validate([
            'kader_id' => ['nullable', 'exists:kaders,id'],
            'nama_pengurus' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'bidang' => ['required', 'string', 'max:255'],
            'periode' => ['required', 'string', 'max:30'],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
