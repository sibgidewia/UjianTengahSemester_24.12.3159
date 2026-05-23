@extends('layouts.admin')

@section('title', 'Edit Partner - Admin')
@section('page_title', 'Edit Partner')
@section('page_subtitle', 'Ubah detail partner.')

@section('content')

<div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm max-w-3xl">

    <form action="{{ route('admin.partner.update', $partner->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- NAMA PARTNER --}}
        <div>

            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                Nama Partner
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $partner->name) }}"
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


        {{-- LOGO PARTNER --}}
        <div>

            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                Logo Partner
            </label>

            {{-- Preview Logo Lama --}}
            @if($partner->logo_url)

                <div class="mb-4">

                    <img src="{{ asset('storage/' . $partner->logo_url) }}"
                         alt="{{ $partner->name }}"
                         class="w-40 h-40 object-contain rounded-2xl border border-slate-200 p-4 bg-white">

                </div>

            @endif

            {{-- Upload Logo Baru --}}
            <input
                type="file"
                name="logo_url"
                accept="image/*"
                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl"
            >

            <p class="text-xs text-slate-400 mt-2">
                Format: JPG, JPEG, PNG, WEBP (maks 2MB)
            </p>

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

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection