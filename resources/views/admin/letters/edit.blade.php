@extends('layouts.admin')

@section('title', 'Edit Arsip Surat')
@section('page_title', 'Edit Arsip Surat')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm max-w-4xl">
        <form method="POST" action="{{ route('admin.letters.update', $letter) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.letters._form')
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('admin.letters.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-bold cursor-pointer">Perbarui Arsip</button>
            </div>
        </form>
    </div>
@endsection
