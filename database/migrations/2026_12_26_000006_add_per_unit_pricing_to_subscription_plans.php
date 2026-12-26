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
            ->whereNull('max_units')
            ->update([
                'included_units' => 25,
                'extra_unit_monthly_price_npr' => 75,
                'extra_unit_yearly_price_npr' => 750,
            ]);

        DB::statement('ALTER TABLE subscription_plans ADD CONSTRAINT subscription_plans_per_unit_check CHECK ((included_units IS NULL AND extra_unit_monthly_price_npr IS NULL AND extra_unit_yearly_price_npr IS NULL) OR (included_units IS NOT NULL AND extra_unit_monthly_price_npr IS NOT NULL AND extra_unit_yearly_price_npr IS NOT NULL AND max_units IS NULL))');

        // The earlier seeder stored this placeholder; edited numbers are left alone.
        DB::table('system_settings')
            ->where('key', 'support_phone')
            ->where('value', '+977-01-5550100')
            ->update(['value' => '', 'updated_at' => now()]);
        SafeCache::forget('system_setting:support_phone');

        SafeCache::forget(SubscriptionPlan::PUBLIC_CACHE_KEY);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE subscription_plans DROP CONSTRAINT subscription_plans_per_unit_check');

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
