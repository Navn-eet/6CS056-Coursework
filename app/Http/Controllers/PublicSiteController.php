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

    public function legal(string $page): View
    {
        return view('public.legal', [
            'page' => $page,
            'title' => self::LEGAL_PAGES[$page],
            'pages' => self::LEGAL_PAGES,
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
