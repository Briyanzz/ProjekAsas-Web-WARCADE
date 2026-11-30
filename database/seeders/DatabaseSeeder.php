<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password di-hash otomatis lewat cast 'hashed' pada model User
        $admin = User::create([
            'name' => 'Admin WARCADE',
            'email' => 'admin@pusatrilis.test',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Uji',
            'email' => 'user@pusatrilis.test',
            'password' => 'user12345',
            'role' => 'user',
        ]);

        $horor = Category::create(['name' => 'Horor', 'slug' => 'horor', 'description' => 'Gim dengan suasana mencekam dan menegangkan.']);
        $petualangan = Category::create(['name' => 'Petualangan', 'slug' => 'petualangan', 'description' => 'Gim penjelajahan dan pemecahan teka-teki.']);
        Category::create(['name' => 'Aksi', 'slug' => 'aksi', 'description' => 'Gim dengan gameplay cepat dan penuh tantangan.']);

        Game::create([
            'category_id' => $horor->id,
            'user_id' => $admin->id,
            'title' => 'Maze Escape',
            'slug' => 'maze-escape',
            'short_description' => 'Temukan 3 kunci dan kabur dari labirin sebelum baterai senter habis.',
            'description' => 'Jelajahi labirin gelap dari sudut pandang orang pertama. Temukan 3 kunci, jaga health, stamina, dan baterai senter, lalu cari pintu keluar.',
            'thumbnail' => null,
            'itch_url' => 'https://juanpraba.itch.io/maze-escape',
            'github_url' => null,
            'release_date' => '2026-11-26',
            'status' => 'rilis',
        ]);

        Game::create([
            'category_id' => $petualangan->id,
            'user_id' => $admin->id,
            'title' => 'Maze Escape: Chapter 2',
            'slug' => 'maze-escape-chapter-2',
            'short_description' => 'Kelanjutan petualangan labirin dengan area baru (segera hadir).',
            'description' => 'Rencana pengembangan lanjutan Maze Escape dengan peta lebih luas dan musuh baru.',
            'thumbnail' => null,
            'itch_url' => 'https://juanpraba.itch.io/',
            'github_url' => null,
            'release_date' => null,
            'status' => 'segera',
        ]);
    }
}
