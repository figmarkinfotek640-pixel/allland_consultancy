<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_name',
        'author_avatar',
        'rating',
        'review_text',
        'badge',
        'location_tag',
        'review_date',
        'google_review_url',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'integer',
        'display_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc')->latest('id');
    }

    /**
     * Helper to return first letter for avatar fallback
     */
    public function getInitialAttribute(): string
    {
        return strtoupper(mb_substr($this->author_name, 0, 1));
    }
}
