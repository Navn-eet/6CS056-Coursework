<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactEnquiryRequest;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use App\Support\SafeCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pages and endpoints available to guest visitors.
 */
class PublicSiteController extends Controller
{
    public const LEGAL_PAGES = [
        'terms' => 'Terms of Service',
        'privacy' => 'Privacy Policy',
        'subscription-policy' => 'Subscription Policy',
        'cookies' => 'Cookie Policy',
        'acceptable-use' => 'Acceptable Use Policy',
    ];

    public const FAQ_CATEGORIES = [
        'general' => 'General',
        'registration' => 'Registration',
        'subscription' => 'Subscription',
        'properties' => 'Properties',
        'rent' => 'Rent',
        'maintenance' => 'Maintenance',
        'security' => 'Security',
    ];

    /**
     * Summary and sections of each legal page, rendered by the legal view and returned as JSON.
     */
    public const LEGAL_CONTENT = [
        'terms' => [
            'summary' => 'How you may use the public NRN Connect website, and what an enquiry means.',
            'sections' => [
                ['heading' => 'Using this website', 'body' => 'You may browse the public pages of the NRN Connect website, read plans and FAQs, and send enquiries through the contact form. Please use the website lawfully and do not attempt to disrupt it.'],
                ['heading' => 'Enquiries', 'body' => 'An enquiry is a request for information or support. Sending one does not create a subscription or a contract for service. We store the details you submit, as described in the Privacy Policy.'],
                ['heading' => 'Plans and prices', 'body' => 'Plan prices are shown in Nepalese rupees (NPR) and reflect the current listing. Prices and plan limits may change. Online payments are not yet available through this website.'],
                ['heading' => 'Changes to these terms', 'body' => 'We may update these terms. The version published on this page applies from the time it is published.'],
            ],
        ],
        'privacy' => [
            'summary' => 'What we collect when you send an enquiry, and how we use it.',
            'sections' => [
                ['heading' => 'What we collect', 'body' => 'When you send an enquiry we collect your name, email address, category, subject and message. The website also uses the cookies and browser storage described in the Cookies Policy.'],
                ['heading' => 'How we use it', 'body' => 'We use your enquiry details to respond to you. Each enquiry is stored as a support ticket with a reference code, so the same request can be followed up under that code.'],
                ['heading' => 'Who handles it', 'body' => 'Enquiries are stored in our support system and are handled by the NRN Connect support team.'],
                ['heading' => 'Your choices', 'body' => 'You choose what to include in an enquiry. You can contact us with your reference code to ask about an enquiry you have sent.'],
            ],
        ],
        'subscription-policy' => [
            'summary' => 'How plans, billing options, renewals and cancellation work.',
            'sections' => [
                ['heading' => 'Plans', 'body' => 'Plans are listed on the Pricing page with monthly and yearly prices in NPR. Each plan shows its limits for properties, units, managers and storage. A limit shown as Unlimited has no maximum.'],
                ['heading' => 'Billing options', 'body' => 'The monthly and yearly options show the price for each billing period. Online payments are not yet available through this website, so selecting a plan on this site does not charge you. Your monthly or yearly choice is saved in your browser only.'],
                ['heading' => 'Renewal and cancellation', 'body' => 'Subscriptions renew at the end of each billing period, on the same plan and interval, until you change or end them. Cancellation steps for online subscriptions will be set out on this page before online checkout opens.'],
                ['heading' => 'Questions', 'body' => 'If you have a question about a plan or its billing, send an enquiry through the contact form and choose the billing category.'],
            ],
        ],
        'cookies' => [
            'summary' => 'The cookies and browser storage this website uses, and how to manage them.',
            'sections' => [
                ['heading' => 'Session cookie', 'body' => 'The website sets a session cookie so that it can keep your session between requests and show confirmation messages after you send an enquiry.'],
                ['heading' => 'Security token', 'body' => 'A CSRF token is kept in a cookie and checked when you submit a form, so that submissions come from this website.'],
                ['heading' => 'Browser local storage', 'body' => 'Your theme choice (light or dark) and your monthly or yearly billing preference are stored in local storage on your device.'],
                ['heading' => 'Session storage', 'body' => 'While you fill in the contact form, a draft of your enquiry is kept in session storage so it is not lost on reload. The draft is cleared when the enquiry is sent successfully, and session storage is cleared when the tab is closed.'],
                ['heading' => 'Managing these', 'body' => 'You can clear cookies and browser storage in your browser settings. Clearing the theme or billing preference returns it to the default.'],
            ],
        ],
        'acceptable-use' => [
            'summary' => 'What you may and may not do on the public website and in the contact form.',
            'sections' => [
                ['heading' => 'Permitted use', 'body' => 'Use this website to find out about NRN Connect and to send genuine enquiries about its plans, features and support.'],
                ['heading' => 'Prohibited use', 'body' => 'Do not send false, abusive, unlawful or spam content. Do not try to access other people\'s information, probe the website for weaknesses, or overload it. The contact form accepts a limited number of submissions per minute.'],
                ['heading' => 'Sensitive information', 'body' => 'Do not include passwords, payment card details or other sensitive financial information in an enquiry message.'],
                ['heading' => 'Enforcement', 'body' => 'We may refuse or ignore enquiries that do not follow these rules.'],
            ],
        ],
    ];

    /** Lifetime in seconds of the cached public plan, FAQ and announcement lists. */
    public const PUBLIC_CACHE_TTL = 600;

    public function home(): View
    {
        return view('public.home', [
            'plans' => $this->activePlans(),
            'faqs' => $this->activeFaqs()->take(5)->values(),
            'announcements' => $this->liveAnnouncements()->take(3)->values(),
            'categories' => ContactEnquiryRequest::CATEGORIES,
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'supportEmail' => SystemSetting::getValue('support_email'),
            'supportPhone' => SystemSetting::getValue('support_phone'),
        ]);
    }

    public function features(): View
    {
        return view('public.features');
    }

    public function pricing(): View
    {
        return view('public.pricing', [
            'plans' => $this->activePlans(),
            'faqs' => $this->activeFaqs()->where('category', 'subscription')->values(),
        ]);
    }

    public function faqs(): View
    {
        return view('public.faqs', [
            'faqs' => $this->activeFaqs()->take(50)->values(),
            'categories' => self::FAQ_CATEGORIES,
        ]);
    }

    public function searchFaqs(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::in(array_keys(self::FAQ_CATEGORIES))],
        ]);

        $faqs = Faq::active()
            ->category($filters['category'] ?? null)
            ->search($filters['q'] ?? null)
            ->ordered()
            ->limit(50)
            ->get(['id', 'category', 'question', 'answer']);

        return response()->json(['data' => $faqs, 'count' => $faqs->count()]);
    }

    public function announcements(): View
    {
        $live = $this->liveAnnouncements();
        $page = LengthAwarePaginator::resolveCurrentPage();

        return view('public.announcements', [
            'announcements' => (new LengthAwarePaginator(
                $live->forPage($page, 10)->values(),
                $live->count(),
                10,
                $page,
            ))->withPath(Paginator::resolveCurrentPath()),
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('public.about'),
            route('public.features'),
            route('public.pricing'),
            route('public.faqs'),
            route('public.announcements'),
            route('public.contact'),
        ];

        foreach (array_keys(self::LEGAL_PAGES) as $page) {
            $urls[] = route('public.legal', $page);
        }

        return response()
            ->view('public.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        return response(
            "User-agent: *\nDisallow:\n\nSitemap: ".url('/sitemap.xml')."\n",
            200,
            ['Content-Type' => 'text/plain; charset=UTF-8'],
        );
    }

    public function contact(Request $request): View
    {
        $category = $request->query('category');
        $subject = $request->query('subject');

        return view('public.contact', [
            'categories' => ContactEnquiryRequest::CATEGORIES,
            'category' => is_string($category) && isset(ContactEnquiryRequest::CATEGORIES[$category]) ? $category : 'general',
            'subject' => is_string($subject) ? mb_substr($subject, 0, 180) : '',
            'supportEmail' => SystemSetting::getValue('support_email'),
            'supportPhone' => SystemSetting::getValue('support_phone'),
        ]);
    }

    public function storeContact(ContactEnquiryRequest $request): JsonResponse|RedirectResponse
    {
        $ticket = SupportTicket::createWithUniqueReference($request->validated());
        $message = "Thank you. Your enquiry was received with reference {$ticket->reference_code}.";

        if ($request->expectsJson()) {
            return response()->json(['reference_code' => $ticket->reference_code, 'message' => $message], 201);
        }

        return back()->with('success', $message);
    }

    public function legal(Request $request, string $page): View|JsonResponse
    {
        abort_unless(isset(self::LEGAL_PAGES[$page], self::LEGAL_CONTENT[$page]), 404);

        $title = self::LEGAL_PAGES[$page];
        $content = self::LEGAL_CONTENT[$page];

        if ($request->expectsJson()) {
            return response()->json([
                'slug' => $page,
                'title' => $title,
                'summary' => $content['summary'],
                'sections' => $content['sections'],
            ]);
        }

        return view('public.legal', [
            'page' => $page,
            'title' => $title,
            'pages' => self::LEGAL_PAGES,
            'summary' => $content['summary'],
            'sections' => $content['sections'],
        ]);
    }

    /**
     * @return Collection<int, SubscriptionPlan>
     */
    private function activePlans(): Collection
    {
        $rows = SafeCache::remember(SubscriptionPlan::PUBLIC_CACHE_KEY, self::PUBLIC_CACHE_TTL, fn (): array => SubscriptionPlan::active()->ordered()->get()
            ->map(fn (SubscriptionPlan $plan): array => $plan->getAttributes())
            ->all());

        return SubscriptionPlan::hydrate($rows);
    }

    /**
     * @return Collection<int, Faq>
     */
    private function activeFaqs(): Collection
    {
        $rows = SafeCache::remember(Faq::PUBLIC_CACHE_KEY, self::PUBLIC_CACHE_TTL, fn (): array => Faq::active()->ordered()->get()
            ->map(fn (Faq $faq): array => $faq->getAttributes())
            ->all());

        return Faq::hydrate($rows);
    }

    /**
     * Cached rows are filtered by publish and expiry time after the cache read, so scheduled
     * and expired notices stay correct without waiting for the cache to expire.
     *
     * @return Collection<int, Announcement>
     */
    private function liveAnnouncements(): Collection
    {
        $rows = SafeCache::remember(Announcement::PUBLIC_CACHE_KEY, self::PUBLIC_CACHE_TTL, fn (): array => Announcement::activePublic()->latest('published_at')->get()
            ->map(fn (Announcement $announcement): array => $announcement->getAttributes())
            ->all());

        return Announcement::hydrate($rows)
            ->filter(fn (Announcement $announcement): bool => $announcement->isLive())
            ->values();
    }
}
