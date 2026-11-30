@extends('layouts.app')
@section('title', $game->title)
@section('content')
<section class="max-w-6xl mx-auto px-4 py-10">
    <p class="text-sm text-gray-400 mb-4"><a href="{{ route('catalog') }}" class="hover:text-white">Katalog</a> / {{ $game->title }}</p>
    <div class="grid lg:grid-cols-[1fr_420px] gap-8">
        <div class="space-y-4">
            @if ($game->thumbnail)
                <img src="{{ asset('storage/'.$game->thumbnail) }}" alt="{{ $game->title }}" class="w-full h-96 object-cover rounded-2xl">
            @else
                <div class="w-full h-96 rounded-2xl bg-gradient-to-br from-emerald-900 to-blue-950"></div>
            @endif
            @if ($game->screenshots->count())
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($game->screenshots as $shot)
                        <img src="{{ asset('storage/'.$shot->image_path) }}" alt="Screenshot" class="h-28 w-full object-cover rounded-xl">
                    @endforeach
                </div>
            @endif
        </div>
        <aside class="bg-[#171B22] border border-[#2A3140] rounded-2xl p-7 space-y-4 h-fit">
            <div class="flex gap-2">
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-900/60 text-emerald-400">{{ $game->category->name }}</span>
                @if ($game->status === 'segera')
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-900/50 text-amber-300">Segera</span>
                @endif
            </div>
            <h1 class="text-3xl font-bold">{{ $game->title }}</h1>
            <dl class="text-sm divide-y divide-[#2A3140]">
                <div class="flex justify-between py-2"><dt class="text-gray-400">Tanggal rilis</dt><dd class="font-semibold">{{ $game->release_date ? $game->release_date->format('d M Y') : 'Segera' }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-gray-400">Platform</dt><dd class="font-semibold">Windows (PC)</dd></div>
            </dl>
            <p class="text-gray-400 text-sm leading-relaxed">{!! nl2br(e($game->description)) !!}</p>
            <a href="{{ $game->itch_url }}" target="_blank" rel="noopener" class="block text-center px-5 py-3 rounded-xl bg-emerald-400 text-[#06281C] font-semibold hover:bg-emerald-300">Mainkan di itch.io</a>
            @if ($game->github_url)
                <a href="{{ $game->github_url }}" target="_blank" rel="noopener" class="block text-center px-5 py-3 rounded-xl border border-[#2A3140] font-semibold hover:bg-[#1F2430]">Lihat Kode di GitHub</a>
            @endif
        </aside>
    </div>
</section>
@endsection
