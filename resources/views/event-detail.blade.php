@extends('layouts.app')

@section('content')
<main class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-12">

    <!-- Poster -->
    <div class="lg:col-span-1">
        <div class="sticky top-32">

            @if($event->poster_path)
                <img src="{{ asset('storage/'.$event->poster_path) }}"
                    alt="{{ $event->title }}"
                    class="w-full rounded-[2.5rem] shadow-2xl border-8 border-white">
            @else
                <img src="{{ asset('assets/default-event.jpg') }}"
                    alt="No Image"
                    class="w-full rounded-[2.5rem] shadow-2xl border-8 border-white">
            @endif

            <div class="mt-8 p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <h4 class="font-bold mb-4">
                    Kategori
                </h4>

                <p class="font-bold text-slate-800">
                    {{ $event->category?->name ?? 'Belum ada kategori' }}
                </p>
            </div>

        </div>
    </div>


    <!-- Detail -->
    <div class="lg:col-span-2 space-y-10">

        <div class="space-y-4">

            <span class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase">

                {{ $event->category?->name ?? 'Event' }}

            </span>

            <h1 class="text-4xl md:text-5xl font-black leading-tight">
                {{ $event->title }}
            </h1>

            <div class="flex flex-wrap gap-6 text-slate-500">

                <div>
                    📅
                    {{ $event->date ? $event->date->format('d F Y') : '-' }}
                </div>

                <div>
                    📍 {{ $event->location }}
                </div>

            </div>

        </div>


        <!-- Deskripsi -->
        <div>

            <h3 class="text-2xl font-bold mb-4">
                Deskripsi Event
            </h3>

            <p class="text-slate-600 leading-relaxed">
                {!! nl2br(e($event->description)) !!}
            </p>

        </div>


        <!-- Harga -->
        <div class="bg-indigo-600 rounded-[2rem] p-10 text-white">

            <p class="uppercase text-sm opacity-80">
                Harga Tiket
            </p>

            <h2 class="text-5xl font-black mt-2">

                Rp {{ number_format($event->price,0,',','.') }}

            </h2>

            <p class="mt-5">
                Sisa stok:
                <span class="font-bold">
                    {{ $event->stock }}
                </span>
                tiket
            </p>


            @if($event->stock > 0)

                <a href="{{ url('checkout/'.$event->id) }}"
                    class="inline-block mt-6 px-8 py-4 bg-white text-indigo-600 rounded-xl font-bold">

                    Pesan Sekarang

                </a>

            @else

                <button
                    class="mt-6 px-8 py-4 bg-gray-400 rounded-xl cursor-not-allowed">

                    Tiket Habis

                </button>

            @endif

        </div>

    </div>

</main>
@endsection