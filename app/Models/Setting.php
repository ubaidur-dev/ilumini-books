<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Setting extends Model implements HasMedia
{
    use InteractsWithMedia, SoftDeletes;

    protected $fillable = ['key', 'value', 'group'];

    protected $casts = [
        'value' => 'array'
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logos')
             ->singleFile()
             ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml']);
    }

    public function getLogoUrl($type = 'dashboard')
    {
        return $this->getFirstMediaUrl('logos', $type);
    }

    public static function getValue($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    








    public static function setValue(string $key, $value, ?string $group = null): self
    {
        $setting = static::withTrashed()->firstOrNew(['key' => $key]);

        if ($setting->trashed()) {
            $setting->restore();
        }

        $setting->value = $value;
        if ($group !== null) {
            $setting->group = $group;
        }
        $setting->save();

        return $setting;
    }
}
