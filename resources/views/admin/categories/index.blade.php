@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('content')
<section class="max-w-4xl mx-auto px-4 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><h1 class="text-3xl font-bold">Kelola Kategori</h1><p class="text-sm text-gray-400">Kategori untuk mengelompokkan gim</p></div>
        <a href="{{ route('admin.categories.create') }}" class="px-5 py-2.5 rounded-lg bg-emerald-400 text-[#06281C] text-sm font-semibold hover:bg-emerald-300">+ Tambah Kategori</a>
    </div>
    <div class="bg-[#171B22] border border-[#2A3140] rounded-2xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#1F2430] text-gray-400 text-left">
                <tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Deskripsi</th><th class="px-5 py-3">Jumlah gim</th><th class="px-5 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-[#2A3140]">
                @forelse ($categories as $c)
                    <tr>
                        <td class="px-5 py-3 font-semibold">{{ $c->name }}</td>
                        <td class="px-5 py-3 text-gray-400">{{ $c->description }}</td>
                        <td class="px-5 py-3">{{ $c->games_count }}</td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $c) }}" class="px-3 py-1.5 rounded-lg border border-[#2A3140] hover:bg-[#1F2430]">Ubah</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg border border-red-500/50 text-red-400 hover:bg-red-900/30">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-gray-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
