@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita Organisasi')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm max-w-4xl">
        <form method="POST" action="{{ route('admin.news.update', $article) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.news._form')
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('admin.news.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-bold cursor-pointer">Perbarui Berita</button>
            </div>
        </form>
    </div>
@endsection
