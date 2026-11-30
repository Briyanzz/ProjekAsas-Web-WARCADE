@extends('layouts.app')
@section('title', $game->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
@php $inp = 'w-full rounded-lg bg-[#1F2430] border border-[#2A3140] px-3 py-2.5 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400'; @endphp
<section class="max-w-4xl mx-auto px-4 py-10 space-y-6">
    <div><h1 class="text-3xl font-bold">{{ $game->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h1><p class="text-sm text-gray-400">Isi data gim yang akan tampil di katalog</p></div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $game->exists ? route('admin.games.update', $game) : route('admin.games.store') }}"
          class="bg-[#171B22] border border-[#2A3140] rounded-2xl p-8 grid md:grid-cols-2 gap-6">
        @csrf
        @if ($game->exists) @method('PUT') @endif

        <div class="space-y-4">
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Judul gim</label>
                <input type="text" name="title" value="{{ old('title', $game->title) }}" required class="{{ $inp }}">
                @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Kategori</label>
                <select name="category_id" required class="{{ $inp }}">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $game->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Link itch.io</label>
                <input type="url" name="itch_url" value="{{ old('itch_url', $game->itch_url) }}" required class="{{ $inp }}" placeholder="https://namaanda.itch.io/nama-gim">
                @error('itch_url')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Link GitHub (opsional)</label>
                <input type="url" name="github_url" value="{{ old('github_url', $game->github_url) }}" class="{{ $inp }}" placeholder="https://github.com/...">
                @error('github_url')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1.5">Status</label>
                    <select name="status" class="{{ $inp }}">
                        <option value="rilis" @selected(old('status', $game->status ?? 'rilis') === 'rilis')>Rilis</option>
                        <option value="segera" @selected(old('status', $game->status) === 'segera')>Segera</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1.5">Tanggal rilis</label>
                    <input type="date" name="release_date" value="{{ old('release_date', $game->release_date?->format('Y-m-d')) }}" class="{{ $inp }}">
                    @error('release_date')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Thumbnail (JPG/PNG/WEBP, maks. 2 MB)</label>
                @if ($game->thumbnail)
                    <img src="{{ asset('storage/'.$game->thumbnail) }}" class="h-28 rounded-lg mb-2 object-cover" alt="Thumbnail saat ini">
                @endif
                <input type="file" name="thumbnail" accept="image/*" class="{{ $inp }}">
                @error('thumbnail')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Deskripsi singkat</label>
                <input type="text" name="short_description" value="{{ old('short_description', $game->short_description) }}" required class="{{ $inp }}">
                @error('short_description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Deskripsi lengkap</label>
                <textarea name="description" rows="5" required class="{{ $inp }}">{{ old('description', $game->description) }}</textarea>
                @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1.5">Tambah screenshot (boleh lebih dari satu)</label>
                <input type="file" name="screenshots[]" accept="image/*" multiple class="{{ $inp }}">
                @error('screenshots.*')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="md:col-span-2 flex justify-end gap-3">
            <a href="{{ route('admin.games.index') }}" class="px-5 py-2.5 rounded-lg border border-[#2A3140] text-sm font-semibold hover:bg-[#1F2430]">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-400 text-[#06281C] text-sm font-semibold hover:bg-emerald-300">Simpan Produk</button>
        </div>
    </form>

    @if ($game->exists && $game->screenshots->count())
        <div class="bg-[#171B22] border border-[#2A3140] rounded-2xl p-6">
            <h2 class="font-semibold mb-3">Screenshot saat ini</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($game->screenshots as $shot)
                    <div class="space-y-2">
                        <img src="{{ asset('storage/'.$shot->image_path) }}" class="h-24 w-full object-cover rounded-lg" alt="Screenshot">
                        <form method="POST" action="{{ route('admin.screenshots.destroy', $shot) }}" onsubmit="return confirm('Hapus screenshot ini?')">
                            @csrf @method('DELETE')
                            <button class="w-full text-xs px-2 py-1.5 rounded-lg border border-red-500/50 text-red-400 hover:bg-red-900/30">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
