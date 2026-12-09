<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'synopsis', 'publish', 'urlImage', 'author_id', 'category_id'];

    protected function casts(): array
    {
        return ['publish' => 'date:Y-m-d'];
    }

    /** Average of the marks greater than 0 given to a book, 0 when nobody rated it. */
    public static function moyBookMark(int|string $id): float
    {
        return (float) (Mark::where('book_id', (int) $id)->where('mark', '>', 0)->avg('mark') ?? 0);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }
}
