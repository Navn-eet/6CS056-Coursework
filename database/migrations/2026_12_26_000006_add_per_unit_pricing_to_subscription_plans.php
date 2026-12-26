<?php

use App\Models\SubscriptionPlan;
use App\Support\SafeCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->unsignedInteger('included_units')->nullable();
            $table->unsignedInteger('extra_unit_monthly_price_npr')->nullable();
            $table->unsignedInteger('extra_unit_yearly_price_npr')->nullable();
            $table->string('stripe_extra_unit_monthly_price_id', 120)->nullable();
            $table->string('stripe_extra_unit_yearly_price_id', 120)->nullable();
        });

        DB::table('subscription_plans')
            ->where('slug', 'portfolio')
            ->update([
                'included_units' => 25,
                'extra_unit_monthly_price_npr' => 75,
                'extra_unit_yearly_price_npr' => 750,
            ]);

        SafeCache::forget(SubscriptionPlan::PUBLIC_CACHE_KEY);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->dropColumn([
                'included_units',
                'extra_unit_monthly_price_npr',
                'extra_unit_yearly_price_npr',
                'stripe_extra_unit_monthly_price_id',
                'stripe_extra_unit_yearly_price_id',
            ]);
        });
    }
};
