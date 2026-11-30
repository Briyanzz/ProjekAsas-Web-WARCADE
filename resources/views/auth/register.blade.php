@extends('layouts.app')
@section('title', 'Registrasi')
@section('content')
@php $inp = 'w-full rounded-lg bg-[#1F2430] border border-[#2A3140] px-3 py-2.5 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400'; @endphp
<div class="max-w-md mx-auto px-4 py-12">
    <form method="POST" action="{{ route('register') }}" class="bg-[#171B22] border border-[#2A3140] rounded-2xl p-8 space-y-5">
        @csrf
        <div><h1 class="text-2xl font-bold">Buat Akun</h1><p class="text-sm text-gray-400 mt-1">Daftar untuk mengirim laporan.</p></div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Nama lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="{{ $inp }}">
            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="{{ $inp }}">
            @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Kata sandi</label>
            <input type="password" name="password" required class="{{ $inp }}" placeholder="Minimal 8 karakter">
            @error('password')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Konfirmasi kata sandi</label>
            <input type="password" name="password_confirmation" required class="{{ $inp }}">
        </div>
        <button type="submit" class="w-full px-5 py-3 rounded-xl bg-emerald-400 text-[#06281C] font-semibold hover:bg-emerald-300">Daftar</button>
        <p class="text-sm text-gray-400">Sudah punya akun? <a href="{{ route('login') }}" class="text-emerald-400 font-semibold">Masuk</a></p>
    </form>
</div>
@endsection
