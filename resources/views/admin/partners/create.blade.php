@extends('layouts.admin')

@section('title', 'Tambah Partner - Admin')
@section('page_title', 'Tambah Partner')
@section('page_subtitle', 'Tambahkan partner baru.')

@section('content')

<div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm max-w-3xl">

    <form action="{{ route('admin.partner.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-6">

        @csrf

        {{-- NAMA PARTNER --}}
        <div>

            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                Nama Partner
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium"
                placeholder="Masukkan nama partner"
                required
            >

            @error('name')

                <span class="text-red-500 text-sm mt-1">

                    {{ $message }}

                </span>

            @enderror

        </div>


        {{-- LOGO URL --}}
        <<div>

    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
        Logo Partner
    </label>

    <input type="file"
           name="logo_url"
           accept="image/*"
           class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl">

    @error('logo_url')
        <span class="text-red-500 text-sm mt-1">
            {{ $message }}
        </span>
    @enderror

</div>


        {{-- ACTION --}}
        <div class="pt-4 flex justify-end gap-4 border-t border-slate-100">

            <a href="{{ route('admin.partner.index') }}"
               class="px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition">

                Batal

            </a>

            <button
                type="submit"
                class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">

                Simpan Partner

            </button>

        </div>

    </form>

</div>

@endsection