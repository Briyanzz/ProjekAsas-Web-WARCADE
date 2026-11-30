@extends('layouts.app')
@section('title', 'Kelola Produk')
@section('content')
@php $inp = 'rounded-lg bg-[#1F2430] border border-[#2A3140] px-3 py-2.5 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400'; @endphp
<section class="max-w-6xl mx-auto px-4 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><h1 class="text-3xl font-bold">Kelola Produk</h1><p class="text-sm text-gray-400">Gim yang tampil di katalog</p></div>
        <a href="{{ route('admin.games.create') }}" class="px-5 py-2.5 rounded-lg bg-emerald-400 text-[#06281C] text-sm font-semibold hover:bg-emerald-300">+ Tambah Produk</a>
    </div>
    <form method="GET" class="flex gap-3">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul gim…" class="{{ $inp }} flex-1">
        <button class="px-5 py-2.5 rounded-lg border border-[#2A3140] text-sm font-semibold hover:bg-[#1F2430]">Cari</button>
    </form>
    <div class="bg-[#171B22] border border-[#2A3140] rounded-2xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#1F2430] text-gray-400 text-left">
                <tr><th class="px-5 py-3">Judul</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Link itch.io</th><th class="px-5 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-[#2A3140]">
                @forelse ($games as $g)
                    <tr>
                        <td class="px-5 py-3 font-semibold">{{ $g->title }}</td>
                        <td class="px-5 py-3">{{ $g->category->name }}</td>
                        <td class="px-5 py-3">{{ ucfirst($g->status) }}</td>
                        <td class="px-5 py-3"><a href="{{ $g->itch_url }}" target="_blank" rel="noopener" class="text-emerald-400 hover:underline">Buka</a></td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.games.edit', $g) }}" class="px-3 py-1.5 rounded-lg border border-[#2A3140] hover:bg-[#1F2430]">Ubah</a>
                                <form method="POST" action="{{ route('admin.games.destroy', $g) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg border border-red-500/50 text-red-400 hover:bg-red-900/30">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-gray-400">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $games->links() }}
</section>
@endsection
