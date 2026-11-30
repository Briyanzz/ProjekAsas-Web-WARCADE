@extends('layouts.app')
@section('title', 'Kirim Laporan')
@section('content')
@php $inp = 'w-full rounded-lg bg-[#1F2430] border border-[#2A3140] px-3 py-2.5 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400'; @endphp
<div class="max-w-xl mx-auto px-4 py-12">
    <form method="POST" action="{{ route('reports.store') }}" class="bg-[#171B22] border border-[#2A3140] rounded-2xl p-8 space-y-5">
        @csrf
        <div><h1 class="text-2xl font-bold">Kirim Laporan</h1><p class="text-sm text-gray-400 mt-1">Temukan bug atau punya saran? Beri tahu kami.</p></div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Gim</label>
            <select name="game_id" required class="{{ $inp }}">
                <option value="">Pilih gim</option>
                @foreach ($games as $g)
                    <option value="{{ $g->id }}" @selected(old('game_id') == $g->id)>{{ $g->title }}</option>
                @endforeach
            </select>
            @error('game_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Subjek</label>
            <input type="text" name="subject" value="{{ old('subject') }}" required class="{{ $inp }}" placeholder="Ringkasan masalah">
            @error('subject')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Pesan</label>
            <textarea name="message" rows="5" required class="{{ $inp }}" placeholder="Jelaskan secara detail">{{ old('message') }}</textarea>
            @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-lg border border-[#2A3140] text-sm font-semibold hover:bg-[#1F2430]">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-400 text-[#06281C] text-sm font-semibold hover:bg-emerald-300">Kirim Laporan</button>
        </div>
    </form>
</div>
@endsection
