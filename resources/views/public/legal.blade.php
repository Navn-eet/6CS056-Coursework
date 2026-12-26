<x-layouts.public :title="$title">
    <section class="mx-auto max-w-3xl px-4 pb-16 sm:px-6">
        <nav aria-label="Legal pages" class="flex flex-wrap gap-2">
            @foreach ($pages as $slug => $label)
                <x-button
                    :href="route('public.legal', $slug)"
                    :variant="$slug === $page ? 'primary' : 'secondary'"
                    :aria-current="$slug === $page ? 'page' : null"
                >{{ $label }}</x-button>
            @endforeach
        </nav>

        <h1 class="mt-10 font-tight text-4xl text-ink sm:text-5xl">{{ $title }}</h1>

        <div class="mt-8 space-y-8 text-sm leading-7 text-muted">
            @switch($page)
                @case('terms')
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Using this website</h2>
                        <p class="mt-2">You may browse the public pages of the NRN Connect website, read plans and FAQs, and send enquiries through the contact form. Please use the website lawfully and do not attempt to disrupt it.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Enquiries</h2>
                        <p class="mt-2">An enquiry is a request for information or support. Sending one does not create a subscription or a contract for service. We store the details you submit, as described in the Privacy Policy.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Plans and prices</h2>
                        <p class="mt-2">Plan prices are shown in Nepalese rupees (NPR) and reflect the current listing. Prices and plan limits may change. Online payments are not yet available through this website.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Changes to these terms</h2>
                        <p class="mt-2">We may update these terms. The version published on this page applies from the time it is published.</p>
                    </div>
                    @break

                @case('privacy')
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">What we collect</h2>
                        <p class="mt-2">When you send an enquiry we collect your name, email address, category, subject and message. The website also uses the cookies and browser storage described in the Cookies Policy.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">How we use it</h2>
                        <p class="mt-2">We use your enquiry details to respond to you. Each enquiry is stored as a support ticket with a reference code, so the same request can be followed up under that code.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Who handles it</h2>
                        <p class="mt-2">Enquiries are stored in our support system and are handled by the NRN Connect support team.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Your choices</h2>
                        <p class="mt-2">You choose what to include in an enquiry. You can contact us with your reference code to ask about an enquiry you have sent.</p>
                    </div>
                    @break

                @case('subscription-policy')
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Plans</h2>
                        <p class="mt-2">Plans are listed on the Pricing page with monthly and yearly prices in NPR. Each plan shows its limits for properties, units, managers and storage. A limit shown as Unlimited has no maximum.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Billing options</h2>
                        <p class="mt-2">The monthly and yearly options show the price for each billing period. Online payments are not yet available through this website, so selecting a plan on this site does not charge you. Your monthly or yearly choice is saved in your browser only.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Renewal and cancellation</h2>
                        <p class="mt-2">Subscriptions renew at the end of each billing period, on the same plan and interval, until you change or end them. Cancellation steps for online subscriptions will be set out on this page before online checkout opens.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Questions</h2>
                        <p class="mt-2">If you have a question about a plan or its billing, send an enquiry through the contact form and choose the billing category.</p>
                    </div>
                    @break

                @case('cookies')
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Session cookie</h2>
                        <p class="mt-2">The website sets a session cookie so that it can keep your session between requests and show confirmation messages after you send an enquiry.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Security token</h2>
                        <p class="mt-2">A CSRF token is kept in a cookie and checked when you submit a form, so that submissions come from this website.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Browser local storage</h2>
                        <p class="mt-2">Your theme choice (light or dark) and your monthly or yearly billing preference are stored in local storage on your device.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Session storage</h2>
                        <p class="mt-2">While you fill in the contact form, a draft of your enquiry is kept in session storage so it is not lost on reload. The draft is cleared when the enquiry is sent successfully, and session storage is cleared when the tab is closed.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Managing these</h2>
                        <p class="mt-2">You can clear cookies and browser storage in your browser settings. Clearing the theme or billing preference returns it to the default.</p>
                    </div>
                    @break

                @case('acceptable-use')
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Permitted use</h2>
                        <p class="mt-2">Use this website to find out about NRN Connect and to send genuine enquiries about its plans, features and support.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Prohibited use</h2>
                        <p class="mt-2">Do not send false, abusive, unlawful or spam content. Do not try to access other people's information, probe the website for weaknesses, or overload it. The contact form accepts a limited number of submissions per minute.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Sensitive information</h2>
                        <p class="mt-2">Do not include passwords, payment card details or other sensitive financial information in an enquiry message.</p>
                    </div>
                    <div>
                        <h2 class="font-tight text-lg font-semibold text-ink">Enforcement</h2>
                        <p class="mt-2">We may refuse or ignore enquiries that do not follow these rules.</p>
                    </div>
                    @break
            @endswitch
        </div>
    </section>
</x-layouts.public>
