@extends('layouts.app')

@section('content')
<main class="max-w-3xl mx-auto px-6 py-20">

    <div class="mb-12">

        <a href="{{ url('event/'.$event->id) }}"
            class="text-indigo-600 font-bold flex items-center gap-2 mb-6">

            ← Kembali ke Event

        </a>

        <h1 class="text-4xl font-extrabold">
            Checkout
        </h1>

        <p class="text-slate-500 mt-2">
            Lengkapi data Anda untuk mendapatkan tiket.
        </p>

    </div>


    <div class="grid grid-cols-1 gap-8">

        <!-- Summary -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">

            <h3 class="text-xl font-bold mb-6 border-b pb-4">
                Pesanan Anda
            </h3>

            <div class="flex gap-6 items-start">

                <img
                    src="{{ asset('storage/'.$event->poster_path) }}"
                    class="w-24 h-24 rounded-2xl object-cover">

                <div>

                    <h4 class="font-extrabold text-lg">
                        {{ $event->title }}
                    </h4>

                    <p class="text-slate-500">

                        {{ $event->date->format('d M Y') }}

                        •

                        {{ $event->location }}

                    </p>

                    <p class="text-indigo-600 font-bold mt-2">

                        1 x Rp
                        {{ number_format($event->price,0,',','.') }}

                    </p>

                </div>

            </div>


            @php
                $fee = 5000;
                $total = $event->price + $fee;
            @endphp

            <div class="mt-8 pt-6 border-t space-y-3">

                <div class="flex justify-between text-slate-500">

                    <span>Harga Tiket</span>

                    <span>
                        Rp {{ number_format($event->price,0,',','.') }}
                    </span>

                </div>

                <div class="flex justify-between text-slate-500">

                    <span>Biaya Layanan</span>

                    <span>
                        Rp {{ number_format($fee,0,',','.') }}
                    </span>

                </div>

                <div class="flex justify-between text-2xl font-black mt-4 pt-4 border-t">

                    <span>Total Bayar</span>

                    <span class="text-indigo-600">

                        Rp {{ number_format($total,0,',','.') }}

                    </span>

                </div>

            </div>

        </div>


        <!-- Form -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">

            <h3 class="text-xl font-bold mb-6 text-indigo-600">
                📦 Data Pemesan
            </h3>

            <form action="{{ url('my-ticket') }}" method="POST">

                @csrf

                <input type="hidden"
                    name="event_id"
                    value="{{ $event->id }}">

                <div class="space-y-6">

                    <div>

                        <label>Nama Lengkap</label>

                        <input
                            type="text"
                            name="name"
                            class="w-full px-5 py-4 border rounded-2xl"
                            required>

                    </div>

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                class="w-full px-5 py-4 border rounded-2xl"
                                required>

                        </div>

                        <div>

                            <label>No WhatsApp</label>

                            <input
                                type="text"
                                name="phone"
                                class="w-full px-5 py-4 border rounded-2xl"
                                required>

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="w-full py-5 bg-indigo-600 text-white rounded-2xl font-bold">

                        Bayar Sekarang

                    </button>

                </div>

            </form>

        </div>

    </div>

</main>
@endsection