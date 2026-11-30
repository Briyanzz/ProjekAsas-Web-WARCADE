<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'category_id', 'user_id', 'title', 'slug', 'short_description',
        'description', 'thumbnail', 'itch_url', 'github_url', 'release_date', 'status',
    ];

    protected function casts(): array
    {
        return ['release_date' => 'date'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function screenshots(): HasMany
    {
        return $this->hasMany(GameScreenshot::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
