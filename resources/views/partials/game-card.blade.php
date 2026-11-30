<div class="bg-[#171B22] border border-[#2A3140] rounded-2xl overflow-hidden flex flex-col">
    @if ($game->thumbnail)
        <img src="{{ asset('storage/'.$game->thumbnail) }}" alt="{{ $game->title }}" class="h-48 w-full object-cover">
    @else
        <div class="h-48 w-full bg-gradient-to-br from-emerald-900 to-blue-950"></div>
    @endif
    <div class="p-5 flex flex-col gap-2 flex-1">
        <div class="flex gap-2 items-center">
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-900/60 text-emerald-400">{{ $game->category->name }}</span>
            @if ($game->status === 'segera')
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-900/50 text-amber-300">Segera</span>
            @endif
        </div>
        <h3 class="text-xl font-bold">{{ $game->title }}</h3>
        <p class="text-sm text-gray-400 flex-1">{{ $game->short_description }}</p>
        <div class="flex gap-2 pt-2">
            <a href="{{ route('games.show', $game) }}" class="px-4 py-2 rounded-lg border border-[#2A3140] text-sm font-semibold hover:bg-[#1F2430]">Detail</a>
            <a href="{{ $game->itch_url }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-lg bg-emerald-400 text-[#06281C] text-sm font-semibold hover:bg-emerald-300">Mainkan</a>
        </div>
    </div>
</div>
