<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('q');
        $status = $request->get('status');

        $query = News::orderByDesc('tanggal_publikasi')->orderByDesc('id');

        if ($search) {
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($status && in_array($status, ['published', 'draft'], true)) {
            $query->where('status', $status);
        }

        $news = $query->paginate(12)->withQueryString();

        return view('admin.news.index', compact('news', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateNews($request);
        $validated['slug'] = $this->uniqueSlug($validated['judul']);
        $validated['author_id'] = auth()->id();

        if ($request->hasFile('gambar')) {
            $validated['gambar_path'] = $request->file('gambar')->store('berita', 'public');
        }

        $article = News::create($validated);
        ActivityLog::record('Berita', 'create', "Menambahkan berita: {$article->judul}");

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', ['article' => $news]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $this->validateNews($request);
        if ($news->judul !== $validated['judul']) {
            $validated['slug'] = $this->uniqueSlug($validated['judul'], $news->id);
        }

        if ($request->hasFile('gambar')) {
            if ($news->gambar_path) {
                Storage::disk('public')->delete($news->gambar_path);
            }
            $validated['gambar_path'] = $request->file('gambar')->store('berita', 'public');
        }

        $news->update($validated);
        ActivityLog::record('Berita', 'update', "Memperbarui berita: {$news->judul}");

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $judul = $news->judul;
        if ($news->gambar_path) {
            Storage::disk('public')->delete($news->gambar_path);
        }

        $news->delete();
        ActivityLog::record('Berita', 'delete', "Menghapus berita: {$judul}");

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function validateNews(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'tanggal_publikasi' => ['required', 'date'],
            'status' => ['required', Rule::in(['published', 'draft'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }

    private function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'berita';
        $slug = $base;
        $counter = 1;

        while (News::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
