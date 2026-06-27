<?php

namespace App\Models;

use App\Support\ThemeColors;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Brand extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia;

    protected $fillable = ['name', 'website', 'is_active', 'sort_order'];

    public $translatable = ['name'];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml']);
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->getFirstMediaUrl('logo')
            ?: ThemeColors::uiAvatarUrl(
                $this->getTranslation('name', app()->getLocale(), false),
                128,
                true
            );
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
