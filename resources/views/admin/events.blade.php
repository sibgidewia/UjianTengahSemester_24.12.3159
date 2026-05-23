@extends('layouts.app')

@section('content')
<main class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-12">

    <!-- Poster -->
    <div class="lg:col-span-1">
        <div class="sticky top-32">

            <img src="{{ asset('storage/'.$event->poster_path) }}"
                alt="{{ $event->title }}"
                class="w-full rounded-[2.5rem] shadow-2xl border-8 border-white">

            <div class="mt-8 p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">

                <h4 class="font-bold mb-4">
                    Kategori
                </h4>

                <p class="font-bold text-slate-800">
                    {{ $event->category?->name }}
                </p>

            </div>

        </div>
    </div>


    <!-- Detail -->
    <div class="lg:col-span-2 space-y-12">

        <div class="space-y-4">

            <span class="px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase">

                {{ $event->category?->name }}

            </span>

            <h1 class="text-4xl md:text-5xl font-black">
                {{ $event->title }}
            </h1>

            <div class="flex flex-wrap gap-6 text-slate-500">

                <div>
                    📅 {{ $event->date->format('d F Y') }}
                </div>

                <div>
                    📍 {{ $event->location }}
                </div>

            </div>

        </div>


        <div>

            <h3 class="text-2xl font-bold mb-4">
                Deskripsi Event
            </h3>

            <p class="text-slate-600">
                {!! nl2br(e($event->description)) !!}
            </p>

        </div>


        <div class="bg-indigo-600 rounded-3xl p-10 text-white">

            <p>Harga Tiket</p>

            <h2 class="text-5xl font-black">

                Rp {{ number_format($event->price,0,',','.') }}

            </h2>

            <p class="mt-4">
                Sisa stok:
                {{ $event->stock }} tiket
            </p>

            <a href="{{ url('checkout/'.$event->id) }}"
                class="inline-block mt-5 px-8 py-4 bg-white text-indigo-600 rounded-xl">

                Pesan Sekarang

            </a>

        </div>

    </div>

</main>
@endsection