@extends('layouts.app')
@section('title', 'Katalog Gim')
@section('content')
@php $inp = 'rounded-lg bg-[#1F2430] border border-[#2A3140] px-3 py-2.5 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400'; @endphp
<section class="max-w-6xl mx-auto px-4 py-10 space-y-6">
    <h1 class="text-3xl font-bold">Katalog Gim</h1>
    <form method="GET" action="{{ route('catalog') }}" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari gim…" class="{{ $inp }} flex-1 min-w-[200px]">
        <select name="kategori" class="{{ $inp }}">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected($cat == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-400 text-[#06281C] text-sm font-semibold hover:bg-emerald-300">Cari</button>
    </form>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($games as $game)
            @include('partials.game-card', ['game' => $game])
        @empty
            <p class="text-gray-400 col-span-full">Gim tidak ditemukan.</p>
        @endforelse
    </div>
    <div>{{ $games->links() }}</div>
</section>
@endsection
