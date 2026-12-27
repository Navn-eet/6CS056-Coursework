<?php

namespace App\Models;

use App\Support\SafeCache;
use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * A frequently asked question shown on the public site, grouped by category.
 *
 * @property int $id
 * @property string $category
 * @property string $question
 * @property string $answer
 * @property bool $is_active
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['category', 'question', 'answer', 'is_active', 'sort_order'])]
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory;

    /** Cache key for the active FAQs read by the public site. */
    public const PUBLIC_CACHE_KEY = 'public.faqs.active';

    protected static function booted(): void
    {
        $forgetPublicCache = static fn () => DB::afterCommit(static fn () => SafeCache::forget(self::PUBLIC_CACHE_KEY));

        static::saved($forgetPublicCache);
        static::deleted($forgetPublicCache);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Limit the query to FAQs that are active.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Order the query by sort order, then by id.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Limit the query to one category. A null or empty category applies no filter.
     */
    public function scopeCategory(Builder $query, ?string $category): void
    {
        if ($category === null || $category === '') {
            return;
        }

        $query->where('category', $category);
    }

    /**
     * Match the question or answer against a term. A null or blank term applies no filter.
     * The OR condition is grouped so it never escapes the other constraints of the query.
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if ($term === null || trim($term) === '') {
            return;
        }

        $pattern = '%'.addcslashes(trim($term), '%_\\').'%';

        $query->where(function ($sub) use ($pattern): void {
            $sub->where('question', 'like', $pattern)
                ->orWhere('answer', 'like', $pattern);
        });
    }
}
