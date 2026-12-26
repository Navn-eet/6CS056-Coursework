<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactEnquiryRequest;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function home(): View
    {
        return view('public.home', [
            'plans' => SubscriptionPlan::active()->ordered()->get(),
            'faqs' => Faq::active()->ordered()->limit(5)->get(),
            'announcements' => Announcement::visiblePublic()->latest('published_at')->limit(3)->get(),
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
            'plans' => SubscriptionPlan::active()->ordered()->get(),
            'faqs' => Faq::active()->category('subscription')->ordered()->get(),
        ]);
    }

    public function faqs(): View
    {
        return view('public.faqs', [
            'faqs' => Faq::active()->ordered()->limit(50)->get(),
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
        return view('public.announcements', [
            'announcements' => Announcement::visiblePublic()->latest('published_at')->paginate(10),
        ]);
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
}
