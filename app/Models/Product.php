<?php

namespace App\Models;

use App\Support\ThemeColors;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class Product extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia;

    protected $fillable = ['name', 'description', 'price', 'brand_id', 'is_active', 'sort_order'];

    public $translatable = ['name', 'description'];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
            'price'      => 'decimal:2',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(200)
            ->height(200)
            ->sharpen(10)
            ->nonQueued();
    }

    public function getPrimaryMedia(): ?Media
    {
        $images = $this->getMedia('images');

        if ($images->isEmpty()) {
            return null;
        }

        return $images->first(fn (Media $media) => $media->getCustomProperty('is_primary'))
            ?? $images->first();
    }

    public static function previewUrl(Media $media): string
    {
        if ($media->hasGeneratedConversion('thumb')) {
            return $media->getFullUrl('thumb');
        }

        return $media->getFullUrl();
    }

    public function getThumbnailAttribute(): string
    {
        $media = $this->getPrimaryMedia();

        if (! $media) {
            return 'https://placehold.co/200x200/' . ThemeColors::currentPrimaryHex() . '/ffffff?text=No+Image';
        }

        return self::previewUrl($media);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
