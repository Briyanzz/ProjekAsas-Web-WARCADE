@extends('layouts.app')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('content')
@php $inp = 'w-full rounded-lg bg-[#1F2430] border border-[#2A3140] px-3 py-2.5 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400'; @endphp
<div class="max-w-xl mx-auto px-4 py-10">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="bg-[#171B22] border border-[#2A3140] rounded-2xl p-8 space-y-5">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <h1 class="text-2xl font-bold">{{ $category->exists ? 'Ubah Kategori' : 'Tambah Kategori' }}</h1>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Nama kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="{{ $inp }}">
            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Deskripsi (opsional)</label>
            <textarea name="description" rows="3" class="{{ $inp }}">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-lg border border-[#2A3140] text-sm font-semibold hover:bg-[#1F2430]">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-400 text-[#06281C] text-sm font-semibold hover:bg-emerald-300">Simpan</button>
        </div>
    </form>
</div>
@endsection
