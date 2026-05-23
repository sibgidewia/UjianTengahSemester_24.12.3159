@extends('layouts.admin')

@section('title', 'Kelola Partner - Admin')
@section('page_title', 'Kelola Partner')
@section('page_subtitle', 'Kelola daftar partner yang bekerja sama.')

@section('content')

<div class="mb-6 text-right">

    <a href="{{ route('admin.partner.create') }}"
       class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition">

        + Tambah Partner Baru

    </a>

</div>
<form action="{{ route('admin.partner.index') }}"
          method="GET"
          class="w-full max-w-md">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari partner..."
            class="w-full px-5 py-3 border-2 border-slate-200 rounded-2xl focus:border-indigo-600 outline-none">

    </form>

<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">

    <div class="overflow-x-auto">

    
        <table class="w-full text-left border-collapse">

            {{-- HEADER --}}
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">

                <tr>

                    <th class="px-8 py-4 w-16">
                        No
                    </th>

                    <th class="px-8 py-4 text-center">
                        Logo
                    </th>

                    <th class="px-8 py-4">
                        Partner
                    </th>

                    <th class="px-8 py-4 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>


            {{-- BODY --}}
            <tbody class="divide-y border-t">

                @forelse($partners as $partner)

                    <tr class="hover:bg-slate-50/50 transition">

                        {{-- NUMBER --}}
                        <td class="px-8 py-6 font-bold text-slate-400">

                            {{ $loop->iteration }}

                        </td>


                        
                        {{-- LOGO --}}
                        <td class="px-8 py-6">

                            <div class="w-48 h-32 flex items-center justify-center mx-auto">

                                @if($partner->logo_url)

                                    <img src="{{ asset('storage/' . $partner->logo_url) }}"
                                        alt="{{ $partner->name }}"
                                        class="max-h-28 w-auto object-contain rounded-2xl border border-slate-100 p-3 bg-white shadow-sm">

                                @else

                                    <div class="text-slate-400 text-sm">

                                        No Logo

                                    </div>

                                @endif

                            </div>

                        </td>


                        {{-- PARTNER --}}
                        <td class="px-8 py-6">

                            <p class="font-black text-slate-800 text-base">

                                {{ $partner->name }}

                            </p>

                            <p class="text-xs text-slate-400">

                                Partner AmikomEventHub

                            </p>

                        </td>


                        {{-- ACTION --}}
                        <td class="px-8 py-6">

                            <div class="flex justify-center gap-2">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.partner.edit', $partner->id) }}"
                                   class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">

                                    <svg class="w-5 h-5"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>

                                    </svg>

                                </a>


                                {{-- DELETE --}}
                                <form action="{{ route('admin.partner.destroy', $partner->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus partner ini?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">

                                        <svg class="w-5 h-5"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>

                                        </svg>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="px-8 py-10 text-center text-slate-500">

                            Belum ada partner yang ditambahkan.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection