@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-20 flex flex-col gap-12 lg:flex-row lg:items-center">
        <div class="flex-1 space-y-8">
            <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">#1 Event Platform</span>
            <h1 class="text-5xl md:text-6xl font-extrabold leading-tight">Temukan & Pesan <span class="text-indigo-600">Tiket Event</span> Impianmu.</h1>
            <p class="text-lg text-slate-500 max-w-xl leading-relaxed">Platform reservasi tiket event yang memudahkan kamu menemukan acara terbaik dari musik, workshop, hingga konferensi kampus. Pesan cepat, aman, dan siapkan diri untuk pengalaman seru bersama AmikomEventHub.</p>
            <div class="flex flex-col gap-4 sm:flex-row">
                <a href="#categories" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-8 py-4 text-lg font-bold text-white shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition">Lihat Kategori</a>
                <a href="#partners" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-8 py-4 text-lg font-bold text-slate-700 hover:border-indigo-600 hover:text-indigo-600 transition">Partner Kami</a>
            </div>
        </div>
        <div class="flex-1 relative">
            <div class="absolute -top-8 -left-8 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute -bottom-8 -right-8 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
            <img src="{{ asset('assets/concert.png') }}" alt="Concert" class="relative z-10 w-full rounded-[2rem] shadow-2xl object-cover aspect-[4/5]">
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="max-w-7xl mx-auto px-6 py-20">
        <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-indigo-600 font-bold uppercase tracking-[0.3em]">Kategori Event</p>
                <h2 class="text-3xl font-extrabold mt-3">Temukan acara berdasarkan kategori.</h2>
                <p class="text-slate-500 mt-2 max-w-2xl">AmikomEventHub membantu kamu memilih event dari berbagai kategori yang mendukung gaya belajar, hiburan, dan networking.</p>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($categories as $category)
                <article class="group bg-white rounded-[2rem] border border-slate-200 p-6 shadow-sm transition hover:shadow-2xl">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="h-16 w-16 rounded-3xl bg-slate-100 overflow-hidden flex items-center justify-center">
                            <img src="{{ $category->logo_url ?: asset('assets/concert.png') }}" alt="Logo {{ $category->name }}" class="h-full w-full object-cover">
                        </div>
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-indigo-600 font-bold">Kategori</p>
                            <h3 class="text-xl font-bold text-slate-900">{{ $category->name }}</h3>
                        </div>
                    </div>
                    <p class="text-slate-500">Jelajahi event terbaik yang cocok untuk kamu dalam kategori {{ strtolower($category->name) }}.</p>
                </article>
            @empty
                <div class="sm:col-span-2 lg:col-span-3 rounded-[2rem] border border-slate-200 bg-white p-10 text-center text-slate-500 shadow-sm">Belum ada kategori tersedia.</div>
            @endforelse
        </div>
    </section>

    <!-- Partners Section -->
    <section id="partners" class="max-w-7xl mx-auto px-6 py-20 bg-slate-50 rounded-[2rem]">
        <div class="mb-10 text-center">
            <p class="text-sm text-indigo-600 font-bold uppercase tracking-[0.3em]">Partner & Sponsor</p>
            <h2 class="text-3xl font-extrabold mt-3">Partner yang mendukung AmikomEventHub.</h2>
            <p class="text-slate-500 mt-2 max-w-2xl mx-auto">AmikomEventHub bekerja bersama mitra terpercaya untuk menghadirkan event berkualitas dan solusi pembayaran yang aman.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($partners as $partner)
                <div class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-6 text-center shadow-sm transition hover:shadow-2xl">
                    <div class="mx-auto mb-5 h-20 w-20 overflow-hidden rounded-3xl bg-slate-100">
                        <img src="{{ $partner->logo_url ?: asset('assets/concert.png') }}" alt="Logo {{ $partner->name }}" class="h-full w-full object-cover">
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">{{ $partner->name }}</h3>
                    <p class="text-sm text-slate-500 mt-3">Partner resmi AmikomEventHub untuk mendukung pengalaman event terbaik.</p>
                </div>
            @empty
                <div class="sm:col-span-2 lg:col-span-4 rounded-[2rem] border border-slate-200 bg-white p-10 text-center text-slate-500 shadow-sm">Belum ada partner terdaftar.</div>
            @endforelse
        </div>
    </section>

    <!-- Events Grid -->
    <section id="events" class="max-w-7xl mx-auto px-6 py-20">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-12">
            <div>
                <h2 class="text-3xl font-extrabold mb-2">Event Terdekat</h2>
                <p class="text-slate-500 font-medium">Jangan sampai ketinggalan acara seru minggu ini!</p>
            </div>
            <div class="flex gap-2">
                <button class="rounded-3xl border border-slate-200 bg-white px-5 py-3 hover:bg-slate-100 transition">Semua Kategori</button>
            </div>
        </div>

        <div class="grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden">
                <div class="relative overflow-hidden aspect-[3/4]">
                    <img src="{{ asset('assets/concert.png') }}" alt="Jazz Night" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4 rounded-lg bg-white/90 px-3 py-1 text-xs font-bold uppercase tracking-widest text-indigo-600">Musik</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">Jazz Night 2024: A Celebration</h3>
                    <p class="text-slate-500 text-sm mb-4">Nikmati malam musik penuh magis bersama artis top dan penonton seru.</p>
                    <div class="flex items-center justify-between pt-4 border-t">
                        <span class="text-2xl font-black text-indigo-600">Rp 150rb</span>
                        <a href="{{ route('events.show', 1) }}" class="rounded-xl bg-indigo-50 px-5 py-2 text-indigo-600 font-bold hover:bg-indigo-600 hover:text-white transition">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden">
                <div class="relative overflow-hidden aspect-[3/4]">
                    <img src="{{ asset('assets/workshop.png') }}" alt="AI & Future" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4 rounded-lg bg-white/90 px-3 py-1 text-xs font-bold uppercase tracking-widest text-indigo-600">Technology</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">AI & Future: Unleash The Power</h3>
                    <p class="text-slate-500 text-sm mb-4">Workshop intensif untuk kamu yang ingin memahami masa depan kecerdasan buatan.</p>
                    <div class="flex items-center justify-between pt-4 border-t">
                        <span class="text-2xl font-black text-indigo-600">Rp 50rb</span>
                        <a href="{{ route('events.show', 1) }}" class="rounded-xl bg-indigo-50 px-5 py-2 text-indigo-600 font-bold hover:bg-indigo-600 hover:text-white transition">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden">
                <div class="relative overflow-hidden aspect-[3/4]">
                    <img src="{{ asset('assets/hackathon.png') }}" alt="Hackathon 2024" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4 rounded-lg bg-white/90 px-3 py-1 text-xs font-bold uppercase tracking-widest text-indigo-600">Coding</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">Hackathon 2024: Ultimate Marathon</h3>
                    <p class="text-slate-500 text-sm mb-4">Bergabung dalam kompetisi coding yang menantang dan berhadiah menarik.</p>
                    <div class="flex items-center justify-between pt-4 border-t">
                        <span class="text-2xl font-black text-indigo-600">Gratis</span>
                        <a href="{{ route('events.show', 1) }}" class="rounded-xl bg-indigo-50 px-5 py-2 text-indigo-600 font-bold hover:bg-indigo-600 hover:text-white transition">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
