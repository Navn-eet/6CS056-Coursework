<?php

namespace App\Models;

use App\Support\SafeCache;
use Database\Factories\SubscriptionPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * A subscription plan shown on the public site, priced in NPR with optional
 * Stripe price identifiers. A null limit means the limit is unlimited.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $monthly_price_npr
 * @property int $yearly_price_npr
 * @property string|null $stripe_monthly_price_id
 * @property string|null $stripe_yearly_price_id
 * @property int|null $max_properties
 * @property int|null $max_units
 * @property int|null $max_managers
 * @property int|null $included_units
 * @property int|null $extra_unit_monthly_price_npr
 * @property int|null $extra_unit_yearly_price_npr
 * @property string|null $stripe_extra_unit_monthly_price_id
 * @property string|null $stripe_extra_unit_yearly_price_id
 * @property int $max_storage_mb
 * @property array<mixed> $features
 * @property bool $is_featured
 * @property bool $is_active
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'slug', 'description', 'monthly_price_npr', 'yearly_price_npr', 'stripe_monthly_price_id', 'stripe_yearly_price_id', 'max_properties', 'max_units', 'max_managers', 'included_units', 'extra_unit_monthly_price_npr', 'extra_unit_yearly_price_npr', 'stripe_extra_unit_monthly_price_id', 'stripe_extra_unit_yearly_price_id', 'max_storage_mb', 'features', 'is_featured', 'is_active', 'sort_order'])]
class SubscriptionPlan extends Model
{
    /** @use HasFactory<SubscriptionPlanFactory> */
    use HasFactory;

    /** Cache key for the active plans read by the public site. */
    public const PUBLIC_CACHE_KEY = 'public.subscription-plans.active';

    protected static function booted(): void
    {
        static::saving(static function (self $plan): void {
            $set = count(array_filter([$plan->included_units, $plan->extra_unit_monthly_price_npr, $plan->extra_unit_yearly_price_npr], static fn ($value): bool => $value !== null));
            if ($set !== 0 && ($set !== 3 || $plan->max_units !== null)) {
                throw new InvalidArgumentException('Per-unit pricing needs the included units and both extra unit rates, on a plan without a unit limit.');
            }
        });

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
            'features' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'included_units' => 'integer',
            'extra_unit_monthly_price_npr' => 'integer',
            'extra_unit_yearly_price_npr' => 'integer',
        ];
    }

    /**
     * Limit the query to plans that are active.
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
}
