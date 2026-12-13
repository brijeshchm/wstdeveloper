@extends('site.layouts.app')
@section('title', trim($categoryDetails->meta_title ?? '') ?: ($categoryDetails->name . ' Services | Web Solution Technology'))
@section('description', $categoryDetails->meta_description ?: ($categoryDetails->descripion ?? ''))

@section('content')
@php
    $categoryName = trim((string) $categoryDetails->name);

    $categoryUrl = route('service.details', [
        'slug' => $categoryDetails->slug,
    ]);

    $contactUrl = route('contact-us');

    $intro = trim(strip_tags(
        $categoryDetails->defination
            ?: ($categoryDetails->meta_description ?? '')
    ));

    $subtitle = trim((string) (
        $categoryDetails->subTital
            ?: ($categoryDetails->subtitle ?? '')
    ));

    $serviceList = collect($services ?? [])
        ->filter(fn ($service) => !empty($service->service_slug))
        ->unique('service_slug')
        ->values();

    /*
     * Legacy image format:
     * serialize(['image' => ['src' => 'uploads/example.jpg']])
     */
    $resolveImage = function ($value) {
        $data = $value;

        if (is_string($value)) {
            $value = trim($value);
            $data = json_decode($value, true);

            if (!is_array($data) && preg_match('/^a:\d+:/', $value)) {
                $data = @unserialize($value, [
                    'allowed_classes' => false,
                ]);
            }

            if (!is_array($data)) {
                $data = ['src' => $value];
            }
        }

        if (is_object($data)) {
            $data = (array) $data;
        }

        $src = data_get($data, 'image.src')
            ?: data_get($data, 'src');

        if (!$src && is_array($data)) {
            foreach ($data as $entry) {
                $candidate = data_get($entry, 'src');

                if (is_string($candidate) && trim($candidate) !== '') {
                    $src = $candidate;
                    break;
                }
            }
        }

        if (!is_string($src) || trim($src) === '') {
            return null;
        }

        $src = trim($src);

        if (preg_match('~^https?://~i', $src)) {
            return $src;
        }

        if (
            str_starts_with($src, '//')
            || str_contains($src, ':')
            || preg_match('/^[a-z]:\\\\/i', $src)
        ) {
            return null;
        }

        return asset(ltrim($src, '/'));
    };

    $paragraphs = [];

    for ($n = 1; $n <= 5; $n++) {
        $paragraph = trim((string) (
            $categoryDetails->{'paragraph' . $n} ?? ''
        ));

        if ($paragraph !== '') {
            $paragraphs[] = $paragraph;
        }
    }

    // Convert rich text / line breaks into plain bullet points.
    $aboutText = preg_replace(
        '~<br\s*/?>|</(?:p|div|li)>~i',
        "\n",
        (string) ($categoryDetails->about ?? '')
    );

    $aboutText = html_entity_decode(
        strip_tags($aboutText),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    $bullets = array_values(array_filter(
        array_map('trim', preg_split('/\R/u', $aboutText)),
        fn ($line) => $line !== ''
    ));

    $faqs = [];

    for ($n = 1; $n <= 5; $n++) {
        $question = trim(strip_tags(
            $categoryDetails->{'faqq' . $n} ?? ''
        ));

        $answer = trim(strip_tags(
            $categoryDetails->{'faqa' . $n} ?? ''
        ));

        if ($question !== '' && $answer !== '') {
            $faqs[] = compact('question', 'answer');
        }
    }

    $process = [
        [
            'title' => 'Tell us your goal',
            'description' => 'Share your business needs, existing setup and expected outcomes.',
        ],
        [
            'title' => 'Choose the scope',
            'description' => 'Discuss the relevant services, deliverables and priorities.',
        ],
        [
            'title' => 'Review the proposal',
            'description' => 'Review the proposed cost, milestones and project dependencies.',
        ],
        [
            'title' => 'Start your project',
            'description' => 'Proceed with the agreed scope, review stages and handover plan.',
        ],
    ];

    $schemaItems = [];

    foreach ($serviceList as $index => $service) {
        $schemaItems[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => [
                '@type' => 'Service',
                'name' => $service->name,
                'url' => route('child.details', [
                    'slug' => $categoryDetails->slug,
                    'mslug' => $service->service_slug,
                ]),
                'provider' => [
                    '@type' => 'Organization',
                    'name' => 'Web Solution Technology',
                    'url' => route('home'),
                ],
            ],
        ];
    }

    $schemaGraph = [
        [
            '@type' => 'CollectionPage',
            '@id' => $categoryUrl . '#webpage',
            'name' => $categoryName,
            'url' => $categoryUrl,
            'description' => $intro,
            'mainEntity' => [
                '@id' => $categoryUrl . '#services',
            ],
        ],
        [
            '@type' => 'ItemList',
            '@id' => $categoryUrl . '#services',
            'name' => $categoryName . ' Services',
            'numberOfItems' => $serviceList->count(),
            'itemListElement' => $schemaItems,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => route('home'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Services',
                    'item' => route('services.list'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $categoryName,
                    'item' => $categoryUrl,
                ],
            ],
        ],
    ];

    $pageSchema = [
        '@context' => 'https://schema.org',
        '@graph' => $schemaGraph,
    ];
@endphp

<style>
    .wsc-page {
        --wsc-blue: #2563eb;
        --wsc-ink: #12213b;
        --wsc-muted: #64748b;
        --wsc-border: #e2e8f0;
        color: var(--wsc-ink);
    }

    .wsc-page *,
    .wsc-page *::before,
    .wsc-page *::after {
        box-sizing: border-box;
    }

    .wsc-page section {
        padding: 0;
    }

    .wsc-page .wsc-section {
        padding: 76px 0;
    }

    .wsc-page .wsc-soft {
        background: #f5f8fc;
    }

    .wsc-page .wsc-muted {
        color: var(--wsc-muted);
    }

    .wsc-page .wsc-hero {
        padding: 42px 0 76px;
        color: #fff;
        background:
            radial-gradient(circle at 85% 15%, #2563eb45, transparent 42%),
            linear-gradient(125deg, #0b1426, #163660);
    }

    .wsc-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        list-style: none;
        padding: 0;
        margin: 0 0 7px;
        font-size: 13px;
        color: #cbd5e1;
    }

    .wsc-breadcrumb a {
        color: #bfdbfe;
    }

    .wsc-breadcrumb li + li::before {
        content: "/";
        margin-right: 10px;
        color: #94a3b8;
    }

    .wsc-eyebrow {
        display: inline-block;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
        margin-bottom: 14px;
    }

    .wsc-hero .wsc-eyebrow {
        color: #93c5fd;
    }

    .wsc-page .wsc-title {
        color: #fff;
        font-size: clamp(14px, 4.5vw, 18px);
        line-height: 1.12;
        letter-spacing: -.035em;
        margin-bottom: 12px;
    }

    .wsc-intro {
        font-size: 17px;
        line-height: 1.8;
        color: #cbd5e1;
        max-width: 680px;
    }

    .wsc-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .wsc-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        min-height: 48px;
        padding: 12px 22px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: #2563eb;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: transform .2s, background .2s;
    }

    .wsc-button:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-2px);
    }

    .wsc-button-outline {
        background: transparent;
        border-color: #ffffff45;
    }

    .wsc-button-outline:hover {
        background: #ffffff12;
    }

    .wsc-hero-panel {
        background: #ffffff09;
        border: 1px solid #ffffff25;
        border-radius: 22px;
        padding: 30px;
    }

    .wsc-hero-panel h2 {
        color: #fff;
        font-size: 23px;
        margin-bottom: 20px;
    }

    .wsc-hero-point {
        display: flex;
        gap: 12px;
        margin-bottom: 18px;
        color: #dbeafe;
        font-size: 14px;
        line-height: 1.6;
    }

    .wsc-hero-point:last-child {
        margin-bottom: 0;
    }

    .wsc-hero-point span {
        color: #93c5fd;
        font-weight: 700;
    }

    .wsc-heading {
        font-size: clamp(27px, 3vw, 38px);
        line-height: 1.25;
        letter-spacing: -.025em;
        margin-bottom: 14px;
    }

    .wsc-search-panel {
        border: 1px solid var(--wsc-border);
        border-radius: 18px;
        padding: 24px;
        background: #fff;
        margin-bottom: 30px;
    }

    .wsc-search-row {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .wsc-search {
        width: 100%;
        min-height: 50px;
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        color: #12213b;
        font-size: 15px;
    }

    .wsc-clear {
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 18px;
        background: #fff;
        color: #475569;
        cursor: pointer;
        white-space: nowrap;
    }

    .wsc-result-count {
        margin: 12px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .wsc-service-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--wsc-border);
        border-radius: 18px;
        background: #fff;
        transition: transform .2s, box-shadow .2s, border-color .2s;
    }

    .wsc-service-card:hover {
        transform: translateY(-5px);
        border-color: #93c5fd;
        box-shadow: 0 18px 45px #0f172a0c;
    }

    .wsc-image-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 16 / 9;
        background: linear-gradient(135deg, #eff6ff, #e0e7ff);
        overflow: hidden;
    }

    .wsc-image-wrap img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 20px;
    }

    .wsc-image-fallback {
        font-size: 42px;
        font-weight: 800;
        color: #2563eb;
    }

    .wsc-card-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 25px;
    }

    .wsc-card-label {
        margin-bottom: 10px;
        color: #2563eb;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
    }

    .wsc-card-body h3 {
        font-size: 21px;
        line-height: 1.4;
        margin-bottom: 12px;
    }

    .wsc-card-body h3 a {
        color: #12213b;
    }

    .wsc-card-body h3 a:hover {
        color: #2563eb;
    }

    .wsc-card-description {
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .wsc-card-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: auto;
        padding-top: 18px;
        border-top: 1px solid #edf2f7;
        font-size: 14px;
        font-weight: 700;
        color: #2563eb;
    }

    .wsc-about-panel {
        padding: 36px;
        border: 1px solid var(--wsc-border);
        border-radius: 22px;
        background: #fff;
    }

    .wsc-bullets {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .wsc-bullets li {
        display: flex;
        gap: 12px;
        color: #475569;
        line-height: 1.7;
    }

    .wsc-bullets li::before {
        content: "✓";
        color: #16a34a;
        font-weight: 800;
    }

    .wsc-paragraph {
        color: #475569;
        line-height: 1.9;
        margin: 24px 0 0;
        white-space: pre-line;
    }

    .wsc-step {
        height: 100%;
        padding: 26px;
        border: 1px solid var(--wsc-border);
        border-radius: 16px;
        background: #fff;
    }

    .wsc-step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        margin-bottom: 20px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 800;
    }

    .wsc-step h3 {
        font-size: 18px;
        margin-bottom: 12px;
    }

    .wsc-step p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
    }

    .wsc-faq {
        border: 1px solid var(--wsc-border);
        border-radius: 14px;
        background: #fff;
        padding: 0 22px;
        margin-bottom: 12px;
    }

    .wsc-faq summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 22px 0;
        cursor: pointer;
        list-style: none;
        color: #12213b;
        font-weight: 600;
    }

    .wsc-faq summary::-webkit-details-marker {
        display: none;
    }

    .wsc-faq summary::after {
        content: "+";
        color: #2563eb;
        font-size: 25px;
        flex-shrink: 0;
    }

    .wsc-faq[open] summary::after {
        content: "−";
    }

    .wsc-faq-answer {
        padding: 0 0 22px;
        color: #64748b;
        line-height: 1.8;
        white-space: pre-line;
    }

    .wsc-cta {
        padding: 44px;
        background: linear-gradient(120deg, #11264a, #1d4ed8);
        border-radius: 24px;
        color: #fff;
    }

    .wsc-cta h2 {
        color: #fff;
    }

    .wsc-cta p {
        color: #dbeafe;
    }

    .wsc-page [hidden] {
        display: none !important;
    }

    .wsc-page a:focus-visible,
    .wsc-page button:focus-visible,
    .wsc-page input:focus-visible,
    .wsc-page summary:focus-visible {
        outline: 3px solid #60a5fa;
        outline-offset: 4px;
    }

    @media (max-width: 991px) {
        .wsc-hero-panel {
            margin-top: 32px;
        }

        .wsc-page .wsc-section {
            padding: 48px 0;
        }
    }

    @media (max-width: 575px) {
        .wsc-search-row {
            align-items: stretch;
            flex-direction: column;
        }

        .wsc-bullets {
            grid-template-columns: 1fr;
        }

        .wsc-about-panel,
        .wsc-cta {
            padding: 24px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .wsc-page * {
            transition: none !important;
        }
    }
</style>

<div class="wsc-page">
    {{-- Hero --}}
    <section class="wsc-hero">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="wsc-breadcrumb">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>
                        <a href="{{ route('services.list') }}">Services</a>
                    </li>
                    <li aria-current="page">{{ $categoryName }}</li>
                </ol>
            </nav>

            <div class="row align-items-center">
                <div class="col-lg-7">                   

                    
                     @if(!empty($categoryDetails))
								<?php
						$rating = $categoryDetails->rating;
						$stars = 'star_4.75_new.png';
						$ext = '.png';
						switch ($rating) {
							case 0:
								$stars = 'star_1' . $ext;
								break;
							case 2:
								$stars = 'star_2' . $ext;
								break;
							case 3:
								$stars = 'star_3' . $ext;
								break;
							case 3.5:
								$stars = 'star_3.5_new' . $ext;
								break;
							case 4:
								$stars = 'star_4' . $ext;
								break;
							case 4.5:
								$stars = 'star_4.5_new' . $ext;
								break;
							case 4.75:
								$stars = 'star_4.75_new' . $ext;
								break;
							case 5:
								$stars = 'star_5_new' . $ext;
								break;
						}
										?>
								<div itemscope itemtype="https://schema.org/Product" style="font-size: 12px;font-weight: 500;color:#fff;">
									<div class="text-primary" itemprop="name">
										<h1 class="wsc-title">{{ trim($categoryDetails->h1_heading ?? '') !== ''
    ? trim($categoryDetails->h1_heading)
    : trim($categoryDetails->name ?? '') }}</h1>
									</div>
									<div itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
										<img loading="lazy" itemprop="image" src="{{ asset('site/' . $stars) }}"
											alt="5 Star Rating: Very Good" />
										<span itemprop="ratingValue"><?php if (!empty($categoryDetails->rating)) {
							echo number_format((float) $categoryDetails->rating, 1, '.', '');
						} else {
							echo "1.0";
						} ?></span> out of <span itemprop="bestRating">5</span> based on <span itemprop="ratingCount">{{$categoryDetails->total_rating }}</span> ratings
									</div>
								</div>
					@endif
 
 
 
                    <p class="wsc-intro">
                        {{ $intro ?: 'Explore our services and find the right starting point for your business. Discuss your requirements, project scope and next steps with our team.' }}
                    </p>

                    <div class="wsc-actions">
                        <a href="#explore-services" class="wsc-button">
                            Explore Services <span aria-hidden="true">↓</span>
                        </a>
<style>
    .wsc-button.wsc-button-whatsapp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 20px;
        border: 1px solid #25d366;
        border-radius: 12px;
        background: #25d366;
        color: #052e16;
        box-shadow: 0 6px 16px rgba(37, 211, 102, 0.24);
        font-weight: 700;
        text-decoration: none;
        transition: background-color .2s ease, box-shadow .2s ease;
    }

    .wsc-button.wsc-button-whatsapp:hover {
        background: #1fc15a;
        color: #052e16;
        box-shadow: 0 8px 20px rgba(37, 211, 102, 0.32);
    }

    .wsc-button.wsc-button-whatsapp:focus-visible {
        outline: 3px solid #128c4a;
        outline-offset: 3px;
    }
</style>

            <a href="https://wa.me/919318345497"
            class="wsc-button wsc-button-whatsapp"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Discuss your project on WhatsApp">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 11.5A8.5 8.5 0 0 1 8.7 19.1L3 21l1.9-5.7A8.5 8.5 0 1 1 21 11.5Z"/>
                    <path fill="currentColor" stroke="none"
                        d="M9.2 7.4c-.2-.4-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.4-.3.3-.9.9-.9 2.2s.9 2.5 1 2.7c.1.2 1.7 2.6 4.2 3.6 2 .8 2.5.5 3 .5.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2-.1-.1-.3-.2-.6-.3l-1.7-.8c-.3-.1-.5-.2-.7.1l-.8 1c-.1.2-.3.2-.6.1a6.7 6.7 0 0 1-3.1-2.7c-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.6-1.9Z"/>
                </svg>
                <span>Discuss Your Project</span>
                <span aria-hidden="true">↗</span>
            </a>

                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="wsc-hero-panel">
                        <h2>Find the right solution</h2>

                        <div class="wsc-hero-point">
                            <span aria-hidden="true">01</span>
                            Browse services relevant to your business goals.
                        </div>

                        <div class="wsc-hero-point">
                            <span aria-hidden="true">02</span>
                            Review service details and available information.
                        </div>

                        <div class="wsc-hero-point">
                            <span aria-hidden="true">03</span>
                            Discuss scope, priorities and a project quotation.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Search and service cards --}}
    <section id="explore-services" class="wsc-section">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-12">
                    <span class="wsc-eyebrow">Explore our expertise</span>
                    <h2 class="wsc-heading">{{ $categoryName }} Services</h2>
                    <p class="wsc-muted">
                        {{ $subtitle ?: 'Compare the available services and explore the details that matter to your project.' }}
                    </p>
                </div>
            </div>

            <div class="wsc-search-panel">
                <label for="wsc-search" class="d-block mb-2 fw-bold">
                    What service are you looking for?
                </label>

                <div class="wsc-search-row">
                    <input
                        id="wsc-search"
                        type="search"
                        class="wsc-search"
                        placeholder="Search by service name or requirement..."
                        autocomplete="off"
                        aria-controls="wsc-services-grid"
                    >
                    <button
                        id="wsc-clear"
                        type="button"
                        class="wsc-clear"
                    >
                        Clear search
                    </button>
                </div>

                <p
                    id="wsc-search-status"
                    class="wsc-result-count"
                    role="status"
                    aria-live="polite"
                >
                    {{ $serviceList->count() }} services available
                </p>
            </div>


            
            <div id="wsc-services-grid" class="row">
                @foreach ($serviceList as $service)
                    @php
                        $image = $resolveImage($service->image ?? null);

                        $serviceDescription = trim(strip_tags(
                            $service->meta_description
                                ?: ($service->description ?? '')
                        ));

                        $detailUrl = route('child.details', [
                            'slug' => $categoryDetails->slug,
                            'mslug' => $service->service_slug,
                        ]);
                    @endphp

                    <div
                        class="col-md-6 col-xl-4 mb-4"
                        data-wsc-card
                        data-wsc-search="{{ $service->name . ' ' . $serviceDescription }}"
                    >
                        <article class="wsc-service-card">
                            <a
                                href="{{ $detailUrl }}"
                                class="wsc-image-wrap"
                                tabindex="-1"
                                aria-hidden="true"
                            >
                                @if ($image)
                                    <img
                                        src="{{ $image }}"
                                        alt=""
                                        width="640"
                                        height="360"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <span class="wsc-image-fallback">
                                        {{ \Illuminate\Support\Str::upper(
                                            \Illuminate\Support\Str::substr(
                                                $service->name,
                                                0,
                                                1
                                            )
                                        ) }}
                                    </span>
                                @endif
                            </a>

                            <div class="wsc-card-body">
                                <span class="wsc-card-label">
                                    {{ $categoryName }}
                                </span>

                                <h3>
                                    <a href="{{ $detailUrl }}">
                                        {{ $service->name }}
                                    </a>
                                </h3>

                                <p class="wsc-card-description">
                                    {{ \Illuminate\Support\Str::limit(
                                        $serviceDescription
                                            ?: 'Explore the service details and discuss your business requirements with our team.',
                                        160
                                    ) }}
                                </p>

                                <a href="{{ $detailUrl }}" class="wsc-card-link">
                                    View Service
                                    <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>



            <div
                id="wsc-empty"
                class="wsc-about-panel text-center"
                @if ($serviceList->isNotEmpty()) hidden @endif
            >
                <h3 class="h5">No matching services found</h3>
                <p class="wsc-muted">
                    Try a different keyword or tell us what you need.
                </p>
                <a href="{{ $contactUrl }}" class="wsc-button">
                    Ask Our Team
                </a>
            </div>
        </div>
    </section>

    {{-- Existing category content --}}
    @if (
        !empty($categoryDetails->about_heading)
        || count($bullets)
        || count($paragraphs)
    )
        <section class="wsc-section wsc-soft">
            <div class="container">
                <div class="wsc-about-panel">
                    <span class="wsc-eyebrow">About our services</span>

                    <h2 class="wsc-heading mb-4">
                        {{ $categoryDetails->about_heading ?: ('Explore ' . $categoryName) }}
                    </h2>

                    @if ($aboutText)
                          <p>{!! $aboutText !!} </p>
                    @endif

                <style>
                .wsc-paragraph-list {
                display: grid;
                gap: 12px;
                margin: 0;
                padding: 0;
                list-style: none;
                }

                .wsc-paragraph-list .wsc-paragraph {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                margin: 0;
                line-height: 1.65;
                }

                .wsc-paragraph-arrow {
                display: inline-grid;
                flex: 0 0 24px;
                width: 24px;
                height: 24px;
                place-items: center;
                border-radius: 50%;
                background: #eaf2ff;
                color: #1d4ed8;
                font-size: 14px;
                font-weight: 700;
                line-height: 1;
                }
                </style>

                <ul class="wsc-paragraph-list" role="list">
                @foreach ($paragraphs as $paragraph)
                <li class="wsc-paragraph">
                <span class="wsc-paragraph-arrow" aria-hidden="true">→</span>
                <span>{{ html_entity_decode(
                strip_tags($paragraph),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
                ) }}</span>
                </li>
                @endforeach
                </ul>
                </div>
            </div>
        </section>
    @endif

    {{-- Customer guidance --}}
    <section class="wsc-section">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <span class="wsc-eyebrow">Before you get started</span>
                    <h2 class="wsc-heading">
                        Not sure which service fits your project?
                    </h2>
                    <p class="wsc-muted">
                        Start with the problem you want to solve.
                        Our team can discuss the relevant services
                        and help clarify the proposed scope.
                    </p>
                    <a href="{{ $contactUrl }}" class="wsc-button mt-3">
                        Discuss Your Requirements
                    </a>
                </div>

                <div class="col-lg-7">
                    <div class="wsc-about-panel">
                        <h3 class="h5 mb-4">Helpful details to share</h3>

                        <ul class="wsc-bullets">
                            <li>Your business and target audience.</li>
                            <li>The results you want to achieve.</li>
                            <li>Your current website or software.</li>
                            <li>Features and integrations you need.</li>
                            <li>Your preferred delivery timeline.</li>
                            <li>Your project budget and priorities.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="wsc-section wsc-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="wsc-eyebrow">A clear starting point</span>
                <h2 class="wsc-heading">From your idea to a project plan</h2>
            </div>

            <div class="row">
                @foreach ($process as $step)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="wsc-step">
                            <span class="wsc-step-number">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    @if (count($faqs))
        <section class="wsc-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="text-center mb-5">
                            <span class="wsc-eyebrow">FAQ</span>
                            <h2 class="wsc-heading">
                                Your questions, answered
                            </h2>
                            <p class="wsc-muted">
                                More information about {{ $categoryName }}.
                            </p>
                        </div>

                        @foreach ($faqs as $faq)
                            <details class="wsc-faq">
                                <summary>{{ $faq['question'] }}</summary>
                                <div class="wsc-faq-answer">{{ $faq['answer'] }}</div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Contact CTA --}}
    <section class="wsc-section">
        <div class="container">
            <div class="wsc-cta">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="h3 mb-3">
                            Let’s discuss your next project
                        </h2>
                        <p class="mb-lg-0">
                            Share your requirements and explore the
                            right {{ $categoryName }} services for your business.
                        </p>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                            <a href="tel:+919318345497" class="wsc-button">
                            Contact Our Team <span aria-hidden="true">↗</span>
                            </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="application/ld+json">
{!! json_encode(
    $pageSchema,
    JSON_UNESCAPED_SLASHES
    | JSON_UNESCAPED_UNICODE
    | JSON_HEX_TAG
    | JSON_HEX_AMP
    | JSON_HEX_APOS
    | JSON_HEX_QUOT
) !!}
</script>

<script>
(function () {
    function initCategorySearch() {
        const input = document.getElementById('wsc-search');
        const clear = document.getElementById('wsc-clear');
        const grid = document.getElementById('wsc-services-grid');
        const status = document.getElementById('wsc-search-status');
        const empty = document.getElementById('wsc-empty');

        if (!input || !clear || !grid || !status || !empty) return;

        const cards = Array.from(
            grid.querySelectorAll('[data-wsc-card]')
        );

        function filterServices() {
            const query = input.value.trim().toLocaleLowerCase();
            const words = query.split(/\s+/).filter(Boolean);
            let count = 0;

            cards.forEach(function (card) {
                const text = (
                    card.dataset.wscSearch || ''
                ).toLocaleLowerCase();

                const matches = words.every(function (word) {
                    return text.includes(word);
                });

                card.hidden = !matches;

                if (matches) count++;
            });

            status.textContent = count + (
                count === 1 ? ' service found' : ' services found'
            );

            empty.hidden = count !== 0;
        }

        input.addEventListener('input', filterServices);

        clear.addEventListener('click', function () {
            input.value = '';
            filterServices();
            input.focus();
        });

        filterServices();
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initCategorySearch,
            { once: true }
        );
    } else {
        initCategorySearch();
    }
})();
</script>
@endsection