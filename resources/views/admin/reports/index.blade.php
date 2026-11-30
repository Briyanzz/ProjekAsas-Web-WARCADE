@extends('layouts.app')
@section('title', 'Daftar Laporan')
@section('content')
<section class="max-w-6xl mx-auto px-4 py-10 space-y-6">
    <div><h1 class="text-3xl font-bold">Daftar Laporan</h1><p class="text-sm text-gray-400">Laporan dan masukan dari pengunjung</p></div>
    <div class="bg-[#171B22] border border-[#2A3140] rounded-2xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#1F2430] text-gray-400 text-left">
                <tr><th class="px-5 py-3">Pelapor</th><th class="px-5 py-3">Gim</th><th class="px-5 py-3">Subjek &amp; pesan</th><th class="px-5 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-[#2A3140]">
                @forelse ($reports as $r)
                    <tr class="align-top">
                        <td class="px-5 py-3">{{ $r->user->name }}<div class="text-xs text-gray-500">{{ $r->created_at->format('d M Y H:i') }}</div></td>
                        <td class="px-5 py-3">{{ $r->game->title }}</td>
                        <td class="px-5 py-3"><div class="font-semibold">{{ $r->subject }}</div><div class="text-gray-400">{{ $r->message }}</div></td>
                        <td class="px-5 py-3">
                            <form method="POST" action="{{ route('admin.reports.update', $r) }}" class="flex gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg bg-[#1F2430] border border-[#2A3140] px-2 py-1.5 text-sm">
                                    @foreach (['baru', 'diproses', 'selesai'] as $s)
                                        <option value="{{ $s }}" @selected($r->status === $s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                <button class="px-3 py-1.5 rounded-lg bg-emerald-400 text-[#06281C] font-semibold hover:bg-emerald-300">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-gray-400">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $reports->links() }}
</section>
@endsection
