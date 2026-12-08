<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'thumbnail',
        'benefit',
        'price',
        'max_pax',
        'extra_price_per_pax',
        'duration_minutes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'max_pax' => 'integer',
        'extra_price_per_pax' => 'integer',
    ];

    public function getPortfolioImageUrlAttribute(): ?string
    {
        $category = Str::after($this->slug, 'demo-');
        $filename = match ($category) {
            'photobox', 'the-photobox' => 'photobox.webp',
            'self-photo', 'selfphoto' => 'self-photo.webp',
            'foto-studio', 'the-exclusive' => 'foto-studio.webp',
            default => null,
        };

        return $filename ? asset('images/portfolio/'.$filename) : null;
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->thumbnail ? Storage::disk('s3')->url($this->thumbnail) : $this->portfolio_image_url;
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}
