<?php

namespace App\Models;

use Database\Factories\PersonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'biography', 'birth_date', 'death_date', 'place_of_birth', 'profile_path'])]
class Person extends Model
{
    /** @use HasFactory<PersonFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'death_date' => 'date',
            'popularity' => 'float',
        ];
    }

    /**
     * @return HasMany<MovieCredit, $this>
     */
    public function credits(): HasMany
    {
        return $this->hasMany(MovieCredit::class);
    }
}
