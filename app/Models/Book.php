<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'publisher', 'year',
        'isbn', 'stock', 'cover', 'description',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Accessor otomatis untuk URL sampul buku
    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover) {
            return null;
        }

        // Bersihkan prefix jika tersimpan ganda
        $path = ltrim(str_replace('storage/', '', $this->cover), '/');

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return null;
    }
}