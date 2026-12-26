<?php

namespace App\Models;

use Database\Factories\AnnouncementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * An announcement addressed to one audience, published from a start time and
 * optionally expiring at an end time.
 *
 * @property int $id
 * @property string $title
 * @property string $body
 * @property string $type
 * @property string $audience
 * @property bool $is_active
 * @property Carbon|null $published_at
 * @property Carbon|null $expires_at
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'body', 'type', 'audience', 'is_active', 'published_at', 'expires_at', 'created_by'])]
class Announcement extends Model
{
    /** @use HasFactory<AnnouncementFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Limit the query to active public announcements that are published and not expired.
     * The expiry check is grouped so it never escapes the other constraints of the query.
     */
    public function scopeVisiblePublic(Builder $query): void
    {
        $query->where('audience', 'public')
            ->where('is_active', true)
            ->where('published_at', '<=', now())
            ->where(fn ($w) => $w->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }
}
