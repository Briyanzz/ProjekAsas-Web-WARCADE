@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="max-w-6xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-10 items-center">
    <div class="space-y-5">
        <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-emerald-900/60 text-emerald-400">GIM 3D &bull; PC &bull; ITCH.IO</span>
        <h1 class="text-4xl md:text-5xl font-bold leading-tight">{{ $featured->title ?? 'WARCADE' }}</h1>
        <p class="text-lg text-gray-400">{{ $featured->short_description ?? 'Belum ada gim yang ditampilkan.' }}</p>
        <div class="flex flex-wrap gap-3">
            @if ($featured)
                <a href="{{ $featured->itch_url }}" target="_blank" rel="noopener" class="px-6 py-3 rounded-xl bg-emerald-400 text-[#06281C] font-semibold hover:bg-emerald-300">Mainkan di itch.io</a>
            @endif
            <a href="{{ route('catalog') }}" class="px-6 py-3 rounded-xl border border-[#2A3140] font-semibold hover:bg-[#1F2430]">Lihat Katalog</a>
        </div>
    </div>
    @if ($featured && $featured->thumbnail)
        <img src="{{ asset('storage/'.$featured->thumbnail) }}" alt="{{ $featured->title }}" class="rounded-2xl w-full h-80 object-cover">
    @else
        <div class="rounded-2xl w-full h-80 bg-gradient-to-br from-emerald-900 to-blue-950"></div>
    @endif
</section>

<section class="max-w-6xl mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold">Gim Kami</h2>
    <p class="text-gray-400 mt-1 mb-6">Mainkan gim buatan studio kami</p>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($games as $game)
            @include('partials.game-card', ['game' => $game])
        @empty
            <p class="text-gray-400">Belum ada gim.</p>
        @endforelse
    </div>
</section>
@endsection
