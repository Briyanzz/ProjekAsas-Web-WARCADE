<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 150);
            $table->string('slug', 170)->unique();
            $table->string('short_description');
            $table->text('description');
            $table->string('thumbnail')->nullable();
            $table->string('itch_url');
            $table->string('github_url')->nullable();
            $table->date('release_date')->nullable();
            $table->enum('status', ['rilis', 'segera'])->default('rilis');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
