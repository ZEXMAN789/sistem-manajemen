@extends('layouts.admin')

@section('title', 'Tambah Kader')
@section('page_title', 'Tambah Data Kader Baru')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm max-w-5xl">
        <form method="POST" action="{{ route('admin.kaders.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.kaders._form')

            <div class="mt-8 flex items-center justify-end gap-3">
                <a href="{{ route('admin.kaders.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-bold shadow-sm cursor-pointer">Simpan Data Kader</button>
            </div>
        </form>
    </div>
@endsection
