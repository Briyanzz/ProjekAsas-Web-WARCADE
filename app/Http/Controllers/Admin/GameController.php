<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\GameScreenshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $games = Game::with('category')
            ->when($q, fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.games.index', compact('games', 'q'));
    }

    public function create()
    {
        return view('admin.games.form', [
            'game' => new Game(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $game = Game::create($data);
        $this->saveScreenshots($request, $game);

        return redirect()->route('admin.games.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $game->load('screenshots');

        return view('admin.games.form', [
            'game' => $game,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Game $game)
    {
        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            if ($game->thumbnail) {
                Storage::disk('public')->delete($game->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $game->update($data);
        $this->saveScreenshots($request, $game);

        return redirect()->route('admin.games.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        if ($game->thumbnail) {
            Storage::disk('public')->delete($game->thumbnail);
        }
        foreach ($game->screenshots as $shot) {
            Storage::disk('public')->delete($shot->image_path);
        }
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function destroyScreenshot(GameScreenshot $screenshot)
    {
        Storage::disk('public')->delete($screenshot->image_path);
        $screenshot->delete();

        return back()->with('success', 'Screenshot dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'itch_url' => ['required', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'release_date' => ['nullable', 'date'],
            'status' => ['required', 'in:rilis,segera'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'screenshots.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        unset($data['thumbnail'], $data['screenshots']);

        return $data;
    }

    private function saveScreenshots(Request $request, Game $game): void
    {
        foreach ($request->file('screenshots', []) as $file) {
            $game->screenshots()->create(['image_path' => $file->store('screenshots', 'public')]);
        }
    }

    private function uniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $base = $slug;
        $i = 2;
        while (Game::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
