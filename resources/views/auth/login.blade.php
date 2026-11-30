@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
@php $inp = 'w-full rounded-lg bg-[#1F2430] border border-[#2A3140] px-3 py-2.5 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400'; @endphp
<div class="max-w-md mx-auto px-4 py-12">
    <form method="POST" action="{{ route('login') }}" class="bg-[#171B22] border border-[#2A3140] rounded-2xl p-8 space-y-5">
        @csrf
        <div><h1 class="text-2xl font-bold">Masuk</h1><p class="text-sm text-gray-400 mt-1">Masuk untuk mengelola gim dan melapor.</p></div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="{{ $inp }}" placeholder="nama@email.com">
            @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-400 mb-1.5">Kata sandi</label>
            <input type="password" name="password" required class="{{ $inp }}" placeholder="••••••••">
            @error('password')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-400"><input type="checkbox" name="remember"> Ingat saya</label>
        <button type="submit" class="w-full px-5 py-3 rounded-xl bg-emerald-400 text-[#06281C] font-semibold hover:bg-emerald-300">Masuk</button>
        <p class="text-sm text-gray-400">Belum punya akun? <a href="{{ route('register') }}" class="text-emerald-400 font-semibold">Daftar</a></p>
    </form>
</div>
@endsection
