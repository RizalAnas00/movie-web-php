<?php

namespace App\Models;

use Database\Factories\MovieFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'title', 'original_title', 'slug', 'tagline', 'overview', 'release_date', 'runtime_minutes', 'status',
    'original_language', 'certification', 'budget', 'revenue', 'imdb_id', 'is_adult',
])]
class Movie extends Model
{
    /** @use HasFactory<MovieFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'is_adult' => 'boolean',
            'popularity' => 'float',
            'rating_average' => 'decimal:1',
        ];
    }

    /**
     * @return BelongsToMany<Genre, $this>
     */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    /**
     * @return HasMany<MovieCredit, $this>
     */
    public function credits(): HasMany
    {
        return $this->hasMany(MovieCredit::class);
    }

    /**
     * @return HasMany<MovieImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(MovieImage::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return BelongsToMany<Thread, $this>
     */
    public function threads(): BelongsToMany
    {
        return $this->belongsToMany(Thread::class);
    }
}
