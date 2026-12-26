<?php

namespace App\Models;

use App\Support\SafeCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A key and value pair holding a platform-wide setting, grouped for display.
 * Values are cached for 10 minutes. Secrets and passwords must never be stored here.
 *
 * @property int $id
 * @property string $key
 * @property string|null $value
 * @property string $group
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['key', 'value', 'group'])]
class SystemSetting extends Model
{
    /**
     * Read a setting value. A missing key returns the caller's default, applied after
     * the cache lookup so that a missing key never caches a caller-specific default.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $payload = SafeCache::remember("system_setting:{$key}", 600, function () use ($key): array {
            $setting = static::query()->where('key', $key)->first();

            if ($setting === null) {
                return ['found' => false, 'value' => null];
            }

            return ['found' => true, 'value' => $setting->value];
        });

        return $payload['found'] ? $payload['value'] : $default;
    }

    /**
     * Create or update a setting and clear its cached value.
     */
    public static function setValue(string $key, ?string $value, string $group = 'general'): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group],
        );

        SafeCache::forget("system_setting:{$key}");
    }
}
