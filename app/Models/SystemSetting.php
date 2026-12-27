<?php

namespace App\Models;

use App\Support\SafeCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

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
     * Read a setting value. The key is trimmed and lower-cased before lookup and caching,
     * so case and surrounding-whitespace variants of a key share one cache entry. The database
     * collation may also match accented spellings to the same row, but those are cached under
     * their own key, which setValue() does not clear. A missing key returns the caller's default,
     * applied after the cache lookup so that a missing key never caches a caller-specific default.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $key = strtolower(trim($key));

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
     * Create or update a setting and clear its cached value. The key is trimmed and lower-cased
     * first, the same canonical form getValue() reads. A null $group leaves an existing row's
     * group unchanged; a new row takes the column default 'general'.
     */
    public static function setValue(string $key, ?string $value, ?string $group = null): void
    {
        $key = strtolower(trim($key));

        $values = ['value' => $value];

        if ($group !== null) {
            $values['group'] = $group;
        }

        static::query()->updateOrCreate(
            ['key' => $key],
            $values,
        );

        DB::afterCommit(static fn () => SafeCache::forget("system_setting:{$key}"));
    }
}
