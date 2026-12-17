<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('q');
        $status = $request->get('status');

        $query = Event::orderByDesc('tanggal_kegiatan')->orderByDesc('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($status && in_array($status, Event::STATUS_LIST, true)) {
            $query->where('status', $status);
        }

        $events = $query->paginate(12)->withQueryString();

        return view('admin.events.index', compact('events', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request);
        $validated['slug'] = $this->uniqueSlug($validated['nama_kegiatan']);
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['created_by'] = auth()->id();

        if ($request->hasFile('gambar')) {
            $validated['gambar_path'] = $request->file('gambar')->store('events', 'public');
        }

        $event = Event::create($validated);
        ActivityLog::record('Event', 'create', "Menambahkan agenda event: {$event->nama_kegiatan}");

        return redirect()->route('admin.events.index')
            ->with('success', 'Agenda event berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $this->validateEvent($request);
        if ($event->nama_kegiatan !== $validated['nama_kegiatan']) {
            $validated['slug'] = $this->uniqueSlug($validated['nama_kegiatan'], $event->id);
        }
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('gambar')) {
            if ($event->gambar_path) {
                Storage::disk('public')->delete($event->gambar_path);
            }
            $validated['gambar_path'] = $request->file('gambar')->store('events', 'public');
        }

        $event->update($validated);
        ActivityLog::record('Event', 'update', "Memperbarui agenda event: {$event->nama_kegiatan}");

        return redirect()->route('admin.events.index')
            ->with('success', 'Agenda event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $nama = $event->nama_kegiatan;
        if ($event->gambar_path) {
            Storage::disk('public')->delete($event->gambar_path);
        }

        $event->delete();
        ActivityLog::record('Event', 'delete', "Menghapus agenda event: {$nama}");

        return redirect()->route('admin.events.index')
            ->with('success', 'Agenda event berhasil dihapus.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_kegiatan' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_kegiatan'],
            'lokasi' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(Event::STATUS_LIST)],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }

    private function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'event';
        $slug = $base;
        $counter = 1;

        while (Event::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
