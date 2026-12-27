<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\SubscriptionPlan;
use App\Models\SystemSetting;
use App\Support\SafeCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PublicSiteSeeder extends Seeder
{
    /**
     * Seed the public site reference data. Each table is seeded only when it is
     * empty, so a re-run never recreates rows an administrator has deleted or
     * renamed, and never overwrites edited values. Each table is seeded inside
     * its own transaction, so a partial failure cannot leave it half-seeded.
     * Rows are created on their natural keys, so a concurrent run reuses rows the other run inserted.
     */
    public function run(): void
    {
        if (! SubscriptionPlan::query()->exists()) {
            DB::transaction(function (): void {
                foreach ($this->plans() as $plan) {
                    SubscriptionPlan::createOrFirst(['slug' => $plan['slug']], Arr::except($plan, ['slug']));
                }
            });
        }

        if (! Faq::query()->exists()) {
            DB::transaction(function (): void {
                foreach ($this->faqs() as $faq) {
                    Faq::createOrFirst(
                        ['category' => $faq['category'], 'question' => $faq['question']],
                        Arr::except($faq, ['category', 'question']),
                    );
                }
            });
        }

        if (! Announcement::query()->exists()) {
            DB::transaction(function (): void {
                foreach ($this->announcements() as $announcement) {
                    Announcement::createOrFirst(
                        ['title' => $announcement['title'], 'audience' => $announcement['audience']],
                        Arr::except($announcement, ['title', 'audience']),
                    );
                }
            });
        }

        if (! SystemSetting::query()->exists()) {
            DB::transaction(function (): void {
                foreach ($this->settings() as $key => $setting) {
                    SystemSetting::createOrFirst(
                        ['key' => $key],
                        ['value' => $setting['value'], 'group' => $setting['group']],
                    );

                    DB::afterCommit(static fn () => SafeCache::forget("system_setting:{$key}"));
                }
            });
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function plans(): array
    {
        return [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'For owners with a single property in Nepal.',
                'monthly_price_npr' => 1500,
                'yearly_price_npr' => 15000,
                'stripe_monthly_price_id' => null,
                'stripe_yearly_price_id' => null,
                'max_properties' => 1,
                'max_units' => 5,
                'max_managers' => 1,
                'max_storage_mb' => 500,
                'features' => ['One property', 'Up to five units', 'One property manager'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Growth',
                'slug' => 'growth',
                'description' => 'For owners with several properties and a small team of managers.',
                'monthly_price_npr' => 3500,
                'yearly_price_npr' => 35000,
                'stripe_monthly_price_id' => null,
                'stripe_yearly_price_id' => null,
                'max_properties' => 5,
                'max_units' => 25,
                'max_managers' => 3,
                'max_storage_mb' => 2000,
                'features' => ['Up to five properties', 'Up to 25 units', 'Up to three property managers'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Portfolio',
                'slug' => 'portfolio',
                'description' => 'For owners with a larger portfolio across Nepal.',
                'monthly_price_npr' => 7500,
                'yearly_price_npr' => 75000,
                'stripe_monthly_price_id' => null,
                'stripe_yearly_price_id' => null,
                'max_properties' => null,
                'max_units' => null,
                'max_managers' => null,
                'included_units' => 25,
                'extra_unit_monthly_price_npr' => 75,
                'extra_unit_yearly_price_npr' => 750,
                'stripe_extra_unit_monthly_price_id' => null,
                'stripe_extra_unit_yearly_price_id' => null,
                'max_storage_mb' => 10000,
                'features' => ['Unlimited properties', 'No unit limit, 25 included', 'Unlimited property managers'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function faqs(): array
    {
        return [
            [
                'category' => 'general',
                'question' => 'What is NRN Connect?',
                'answer' => 'NRN Connect is a remote property management platform for Nepali non-resident owners. It helps owners keep track of their properties in Nepal and the people who manage them from abroad.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'general',
                'question' => 'Who is NRN Connect designed for?',
                'answer' => 'It is designed for Nepali citizens living outside Nepal who own residential or commercial property in Nepal and need to oversee it remotely.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'registration',
                'question' => 'How do I create an account?',
                'answer' => 'Select Register on the website and complete the sign-up form with your name, email address and a password.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'registration',
                'question' => 'Can I register if I live outside Nepal?',
                'answer' => 'Yes. Living outside Nepal is the main reason the platform exists, so non-resident owners can register from any country.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'subscription',
                'question' => 'Which subscription plans are available?',
                'answer' => 'There are three plans: Starter, Growth and Portfolio. Each plan shows its monthly and yearly price in Nepali rupees (NPR) and its limits on properties, units, managers and storage.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'subscription',
                'question' => 'How is a subscription billed?',
                'answer' => 'Each plan can be billed monthly or yearly. The billing period you chose is shown in your account.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'properties',
                'question' => 'How many properties can I add?',
                'answer' => 'The number of properties, units and managers you can add depends on your subscription plan. The limits for each plan are listed on the plans page.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'properties',
                'question' => 'Can I manage several properties in different cities?',
                'answer' => 'Yes, as long as the number of properties is within your plan limit. Each property is recorded with its own details.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'rent',
                'question' => 'How is rent paid?',
                'answer' => 'Rent is paid outside the NRN Connect platform, directly between the tenant and the owner or the property manager. The platform does not collect rent.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'rent',
                'question' => 'How is a rent payment verified?',
                'answer' => 'Because rent is paid outside the platform, the person who paid uploads proof of payment, such as a bank transfer receipt, so the payment can be verified.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'maintenance',
                'question' => 'How do I report a maintenance problem?',
                'answer' => 'Describe the problem for the property concerned so that the property manager responsible for it can review the report.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'maintenance',
                'question' => 'Who arranges repairs?',
                'answer' => 'Repairs are arranged between the owner and the property manager responsible for the property.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'security',
                'question' => 'How does NRN Connect protect my password?',
                'answer' => 'Passwords are stored in hashed form, not as plain text. Keep your password private and do not reuse it on other sites.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'security',
                'question' => 'Should I send card or banking details in a message?',
                'answer' => 'No. Never send your password, one-time codes or full card details by email, phone or chat, and report any message that asks for them to support.',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function announcements(): array
    {
        return [
            [
                'title' => 'Welcome to NRN Connect',
                'body' => 'Explore the subscription plans, frequently asked questions and support options on this site.',
                'type' => 'general',
                'audience' => 'public',
                'is_active' => true,
                'published_at' => now()->subDays(14),
                'expires_at' => null,
                'created_by' => null,
            ],
            [
                'title' => 'Prices are shown in Nepali rupees',
                'body' => 'All subscription prices on this site are shown in Nepali rupees (NPR).',
                'type' => 'policy',
                'audience' => 'public',
                'is_active' => true,
                'published_at' => now()->subDays(7),
                'expires_at' => null,
                'created_by' => null,
            ],
            [
                'title' => 'Planned maintenance notices',
                'body' => 'Planned maintenance windows will be announced on this page in advance.',
                'type' => 'maintenance',
                'audience' => 'public',
                'is_active' => true,
                'published_at' => now()->subDays(3),
                'expires_at' => null,
                'created_by' => null,
            ],
        ];
    }

    /**
     * @return array<string, array{value: string, group: string}>
     */
    private function settings(): array
    {
        return [
            'platform_name' => ['value' => 'NRN Connect', 'group' => 'general'],
            'support_email' => ['value' => 'support@nrnconnect.example', 'group' => 'general'],
            'support_phone' => ['value' => '', 'group' => 'general'],
            'default_currency' => ['value' => 'NPR', 'group' => 'general'],
            'date_format' => ['value' => 'Y-m-d', 'group' => 'general'],
            'max_upload_mb' => ['value' => '5', 'group' => 'general'],
        ];
    }
}
