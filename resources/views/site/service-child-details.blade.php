@extends('site.layouts.app')
@section('title', trim($serviceChildDetails->meta_title ?? '') ?: ($serviceChildDetails->name . ' | Web Solution Technology'))
@section('description', trim($serviceChildDetails->meta_description ?? '') ?: ('Explore ' . $serviceChildDetails->name . ' services from Web Solution Technology. Discuss your requirements, project scope and quotation.'))

@section('content')
@php
    $serviceName = trim((string) $serviceChildDetails->name);

    $intro = trim(strip_tags(
        $serviceChildDetails->defination ?? $serviceChildDetails->meta_description??''
    ));

    $categorySlug = $categories->slug ?? $slug;
    $categoryName = $categories->name
        ?? ucwords(str_replace('-', ' ', $categorySlug));

    $serviceUrl = route('child.details', [
        'slug' => $categorySlug,
        'mslug' => $serviceChildDetails->service_slug,
    ]);

    $categoryUrl = route('service.details', [
        'slug' => $categorySlug,
    ]);

    $contactUrl = route('contact-us');

    $serviceList = collect($services ?? [])
        ->filter(fn ($item) => !empty($item->service_slug))
        ->values();

    $relatedServices = $serviceList
        ->reject(fn ($item) =>
            $item->service_slug === $serviceChildDetails->service_slug
        )
        ->take(6);

    /*
     * Supports legacy PHP serialized image data,
     * JSON objects, arrays and direct image paths.
     */
    $imageUrl = function ($value, $key, $fallback = null) {
        $src = null;

        if (is_array($value)) {
            $src = data_get($value, $key . '.src')
                ?? data_get($value, 'src');
        } elseif (is_string($value) && trim($value) !== '') {
            $value = trim($value);
            $decoded = json_decode($value, true);

            if (!is_array($decoded) && preg_match('/^a:\d+:/', $value)) {
                $decoded = @unserialize($value, [
                    'allowed_classes' => false,
                ]);
            }

            if (is_array($decoded)) {
                $src = data_get($decoded, $key . '.src')
                    ?? data_get($decoded, 'src');
            } elseif (
                preg_match('~^(https?://|/?(?:uploads|site|images)/)~i', $value)
            ) {
                $src = $value;
            }
        }

        if (!is_string($src) || trim($src) === '') {
            return $fallback;
        }

        $src = trim($src);

        if (preg_match('~^https?://~i', $src)) {
            return $src;
        }

        if (
            str_starts_with($src, '//')
            || str_contains($src, ':')
        ) {
            return $fallback;
        }

        return asset(ltrim($src, '/'));
    };

    $heroImage = $imageUrl(
        $serviceChildDetails->image ?? null,
        'image',
        asset('site/img/service/service-details-1.jpg')
    );

    $contentSections = [];

    foreach (['one', 'two', 'three', 'four'] as $suffix) {
        $heading = trim((string) (
            $serviceChildDetails->{'heading_' . $suffix} ?? ''
        ));

        $body = (string) (
            $serviceChildDetails->{'description_' . $suffix} ?? ''
        );

        $image = $imageUrl(
            $serviceChildDetails->{'image_' . $suffix} ?? null,
            'image_' . $suffix
        );

        if ($heading !== '' || trim(strip_tags($body)) !== '') {
            $contentSections[] = compact('heading', 'body', 'image');
        }
    }

    $faqs = [];

    for ($n = 1; $n <= 10; $n++) {
        $question = trim(strip_tags(
            $serviceChildDetails->{'faqq' . $n} ?? ''
        ));

        $answer = trim(strip_tags(
            $serviceChildDetails->{'faqa' . $n} ?? ''
        ));

        if ($question !== '' && $answer !== '') {
            $faqs[] = [
                'question' => $question,
                'answer' => $answer,
            ];
        }
    }

    $needs = [
        [
            'number' => '01',
            'title' => 'Start a new project',
            'text' => 'Discuss your business goals, audience and the features you need.',
        ],
        [
            'number' => '02',
            'title' => 'Improve an existing solution',
            'text' => 'Share your current setup and the problems you want to resolve.',
        ],
        [
            'number' => '03',
            'title' => 'Understand scope and cost',
            'text' => 'Get clarity on deliverables, dependencies and the proposed budget.',
        ],
        [
            'number' => '04',
            'title' => 'Plan ongoing support',
            'text' => 'Discuss maintenance, updates and support requirements for your project.',
        ],
    ];

    $process = [
        [
            'title' => 'Share requirements',
            'text' => 'Tell us what you want to achieve and share relevant references.',
        ],
        [
            'title' => 'Define the scope',
            'text' => 'Review proposed deliverables, priorities and project dependencies.',
        ],
        [
            'title' => 'Review the proposal',
            'text' => 'Discuss the quotation, milestones and delivery expectations.',
        ],
        [
            'title' => 'Delivery and handover',
            'text' => 'Review completed work against the agreed scope and handover plan.',
        ],
    ];

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                '@id' => $serviceUrl . '#service',
                'name' => $serviceName,
                'serviceType' => $serviceName,
                'description' => $intro,
                'url' => $serviceUrl,
                'image' => $heroImage,
                'provider' => [
                    '@type' => 'Organization',
                    'name' => 'Web Solution Technology',
                    'url' => route('home'),
                ],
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
                        'name' => $categoryName,
                        'item' => $categoryUrl,
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $serviceName,
                        'item' => $serviceUrl,
                    ],
                ],
            ],
        ],
    ];
@endphp

<style>
    .wst-service {
        --wst-blue: #2563eb;
        --wst-ink: #14213d;
        --wst-muted: #64748b;
        --wst-border: #e2e8f0;
        color: var(--wst-ink);
    }

    .wst-service *,
    .wst-service *::before,
    .wst-service *::after {
        box-sizing: border-box;
    }

    .wst-service section {
        padding: 0;
    }

    .wst-service .wst-section {
        padding: 72px 0;
    }

    .wst-service .wst-muted {
        color: var(--wst-muted);
    }

    .wst-service .wst-hero {
        padding: 64px 0 76px;
        background:
            radial-gradient(circle at 85% 10%, #2563eb40, transparent 40%),
            linear-gradient(120deg, #0b1429, #122c55);
        color: #fff;
    }

    .wst-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        list-style: none;
        padding: 0;
        margin: 0 0 7px;
        font-size: 13px;
    }

    .wst-breadcrumb a {
        color: #bfdbfe;
    }

    .wst-breadcrumb li + li::before {
        content: "/";
        margin-right: 10px;
        color: #94a3b8;
    }

    .wst-eyebrow {
        display: inline-block;
        margin-bottom: 16px;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .wst-hero .wst-eyebrow {
        color: #93c5fd;
    }

    .wst-service .wst-title {
        color: #fff;
       
        font-size: clamp(14px, 4.5vw, 18px);
        line-height: 1.12;
        letter-spacing: -.03em;
        margin-bottom: 12px;
    }

    .wst-hero-copy {
        color: #cbd5e1;
        font-size: 17px;
        line-height: 1.8;
        max-width: 650px;
    }

    .wst-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .wst-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 48px;
        padding: 12px 22px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: #2563eb;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        transition: background .2s, transform .2s;
    }

    .wst-button:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-2px);
    }

    .wst-button-outline {
        background: transparent;
        border-color: #ffffff40;
    }

    .wst-button-outline:hover {
        background: #ffffff12;
    }

    .wst-button:focus-visible,
    .wst-search:focus-visible,
    .wst-faq summary:focus-visible {
        outline: 3px solid #60a5fa;
        outline-offset: 4px;
    }

    .wst-hero-visual {
        padding: 12px;
        border: 1px solid #ffffff26;
        border-radius: 24px;
        background: #ffffff0a;
    }

    .wst-hero-visual img {
        width: 100%;
        aspect-ratio: 4 / 3;
        
        border-radius: 16px;
        display: block;
    }

    .wst-visual-caption {
        padding: 18px 10px 6px;
        color: #cbd5e1;
        font-size: 13px;
    }

    .wst-quicklinks {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 24px;
    }

    .wst-quicklinks a {
        border: 1px solid #ffffff26;
        border-radius: 999px;
        padding: 7px 12px;
        font-size: 12px;
        color: #dbeafe;
    }

    .wst-soft {
        background: #f5f8fc;
    }

    .wst-heading {
        font-size: clamp(26px, 3vw, 36px);
        line-height: 1.25;
        letter-spacing: -.025em;
        margin-bottom: 16px;
    }

    .wst-card {
        height: 100%;
        padding: 26px;
        border: 1px solid var(--wst-border);
        border-radius: 18px;
        background: #fff;
    }

    .wst-card-number {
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
        font-size: 14px;
    }

    .wst-card h3 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .wst-card p {
        margin: 0;
        color: var(--wst-muted);
        line-height: 1.75;
        font-size: 14px;
    }

    .wst-sidebar {
        position: sticky;
        top: 24px;
    }

    .wst-sidebar-box {
        border: 1px solid var(--wst-border);
        border-radius: 18px;
        padding: 24px;
        background: #fff;
        margin-bottom: 22px;
    }

    .wst-search {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 14px;
        margin: 10px 0;
        font-size: 14px;
        background: #f8fafc;
        color: #14213d;
    }

    .wst-service-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .wst-service-links a {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 12px;
        margin-top: 5px;
        border-radius: 9px;
        color: #475569;
        font-size: 14px;
    }

    .wst-service-links a:hover,
    .wst-service-links a[aria-current="page"] {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .wst-consult {
        background: #11264a;
        color: #fff;
        border-color: #11264a;
    }

    .wst-consult h3 {
        color: #fff;
    }

    .wst-consult p {
        color: #cbd5e1;
        font-size: 14px;
    }

    .wst-prose {
        line-height: 1.85;
        color: #475569;
        overflow-wrap: anywhere;
    }

    .wst-prose h2,
    .wst-prose h3,
    .wst-prose h4 {
        color: #14213d;
        margin: 28px 0 14px;
    }

    .wst-prose p {
        margin-bottom: 18px;
    }

    .wst-prose ul,
    .wst-prose ol {
        padding-left: 24px;
        margin-bottom: 20px;
    }

    .wst-prose img {
        max-width: 100%;
        height: auto;
    }

    .wst-prose pre {
        overflow-x: auto;
        padding: 16px;
        background: #f1f5f9;
        border-radius: 10px;
    }

    .wst-content-block {
        margin-top: 36px;
        padding-top: 32px;
        border-top: 1px solid #e2e8f0;
    }

    .wst-content-image {
        width: 100%;
        height: auto;
        max-height: 420px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 24px;
    }

    .wst-checklist {
        list-style: none;
        padding: 0;
        margin: 24px 0 0;
    }

    .wst-checklist li {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
        color: #475569;
    }

    .wst-checklist li::before {
        content: "✓";
        color: #2563eb;
        font-weight: 800;
    }

    .wst-related {
        display: block;
        height: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        background: #fff;
        transition: border-color .2s, transform .2s;
    }

    .wst-related:hover {
        border-color: #93c5fd;
        transform: translateY(-3px);
    }

    .wst-related h3 {
        font-size: 18px;
        line-height: 1.4;
        margin-bottom: 16px;
    }

    .wst-faq {
        padding: 0 22px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
    }

    .wst-faq summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        cursor: pointer;
        list-style: none;
        padding: 22px 0;
        font-weight: 600;
        color: #14213d;
    }

    .wst-faq summary::-webkit-details-marker {
        display: none;
    }

    .wst-faq summary::after {
        content: "+";
        flex-shrink: 0;
        font-size: 24px;
        color: #2563eb;
    }

    .wst-faq[open] summary::after {
        content: "−";
    }

    .wst-faq-answer {
        padding-bottom: 22px;
        color: #64748b;
        line-height: 1.8;
        white-space: pre-line;
    }

    .wst-cta {
        border-radius: 24px;
        padding: 42px;
        background: linear-gradient(120deg, #11264a, #1d4ed8);
        color: #fff;
    }

    .wst-cta h2 {
        color: #fff;
    }

    .wst-cta p {
        color: #dbeafe;
    }

    .wst-service [hidden] {
        display: none !important;
    }

    @media (max-width: 991px) {
        .wst-sidebar {
            position: static;
        }

        .wst-service .wst-section {
            padding: 48px 0;
        }

        .wst-service .wst-hero {
            padding: 40px 0 48px;
        }

        .wst-hero-visual {
            margin-top: 32px;
        }

        .wst-cta {
            padding: 28px;
        }
    }
</style>

<div class="wst-service">
    {{-- Hero --}}
    <section class="wst-hero">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="wst-breadcrumb">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ $categoryUrl }}">{{ $categoryName }}</a>
                    </li>
                    <li aria-current="page">{{ $serviceName }}</li>
                </ol>
            </nav>

            <div class="row ">
                <div class="col-lg-7">                  

                     

@if(!empty($serviceChildDetails))
								<?php
						$rating = $serviceChildDetails->rating;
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
										<h1 class="wst-title">{{ trim($serviceChildDetails->h1_heading ?? '') !== ''
    ? trim($serviceChildDetails->h1_heading)
    : trim($serviceChildDetails->name ?? '') }}</h1>
									</div>
									<div itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
										<img loading="lazy" itemprop="image" src="{{ asset('site/' . $stars) }}"
											alt="5 Star Rating: Very Good" />
										<span itemprop="ratingValue"><?php if (!empty($serviceChildDetails->rating)) {
							echo number_format((float) $serviceChildDetails->rating, 1, '.', '');
						} else {
							echo "1.0";
						} ?></span> out of <span itemprop="bestRating">5</span> based on <span itemprop="ratingCount">{{$serviceChildDetails->total_rating }}</span> ratings
									</div>
								</div>
					@endif
 

 
 

                    <p class="wst-hero-copy">
                        {{ $intro ?: 'Tell us about your business goals. We will help you define the right project scope, requirements and next steps.' }}
                    </p>

                    <div class="wst-actions">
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
            

                        <a href="#service-overview" class="wst-button wst-button-outline">
                            Explore This Service
                        </a>
                    </div>

                    <nav class="wst-quicklinks" aria-label="Service sections">
                        <a href="#customer-needs">Your requirements</a>
                        <a href="#service-process">Our process</a>
                        <a href="#project-cost">Cost factors</a>
                        @if (count($faqs))
                            <a href="#service-faq">FAQs</a>
                        @endif
                    </nav>
                </div>

                <div class="col-lg-5">
                    <div class="wst-hero-visual">
                        <img
                            src="{{ $heroImage }}"
                            alt="{{ $serviceName }}"
                            fetchpriority="high"
                            decoding="async"
                        >
                        <div class="wst-visual-caption">
                            Clear requirements. Defined deliverables.
                            A practical project plan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Customer requirements --}}
    <section id="customer-needs" class="wst-section wst-soft">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8">
                    <span class="wst-eyebrow">Start with your goal</span>
                    <h2 class="wst-heading">What do you need help with?</h2>
                    <p class="wst-muted">
                        Choose the requirement closest to your project
                        and discuss the next steps with our team.
                    </p>
                </div>
            </div>

            <div class="row">
                @foreach ($needs as $need)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="wst-card">
                            <span class="wst-card-number">
                                {{ $need['number'] }}
                            </span>
                            <h3>{{ $need['title'] }}</h3>
                            <p>{{ $need['text'] }}</p>
                            

                      
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>








    
    {{-- Main service content and searchable sidebar --}}
    <section id="service-overview" class="wst-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <span class="wst-eyebrow">Service overview</span>
                    <h2 class="wst-heading">About {{ $serviceName }}</h2>

                    <div class="wst-prose">
                        {{-- Render only HTML sanitized before saving. --}}
                        {!! $serviceChildDetails->description ?? '' !!}
                    </div>

                    @foreach ($contentSections as $block)
                        <div class="wst-content-block">
                            @if ($block['image'])
                                <img
                                    src="{{ $block['image'] }}"
                                    alt="{{ $block['heading'] ?: $serviceName }}"
                                    class="wst-content-image"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @endif

                            @if ($block['heading'] !== '')
                                <h2 class="h4 mb-3">
                                    {{ $block['heading'] }}
                                </h2>
                            @endif

                            <div class="wst-prose">
                                {!! $block['body'] !!}
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="col-lg-4 mt-5 mt-lg-0">
                    <div class="wst-sidebar">
                        <div class="wst-sidebar-box">
                            <h2 class="h5 mb-2">Find a related service</h2>
                            <p class="small wst-muted mb-2">
                                Search services in {{ $categoryName }}.
                            </p>

                            <label for="wst-service-search" class="small">
                                Service name
                            </label>

                            <input
                                id="wst-service-search"
                                type="search"
                                class="wst-search"
                                placeholder="Type a service name..."
                                aria-controls="wst-service-list"
                                autocomplete="off"
                            >

                            <p
                                id="wst-search-status"
                                class="small wst-muted"
                                role="status"
                                aria-live="polite"
                            >
                                {{ $serviceList->count() }} services available
                            </p>

                            <ul id="wst-service-list" class="wst-service-links">
                                @foreach ($serviceList as $item)
                                    <li data-service-name="{{ $item->name }}">
                                        <a
                                            href="{{ route('child.details', [
                                                'slug' => $categorySlug,
                                                'mslug' => $item->service_slug,
                                            ]) }}"
                                            @if ($item->service_slug === $serviceChildDetails->service_slug)
                                                aria-current="page"
                                            @endif
                                        >
                                            <span>{{ $item->name }}</span>
                                            <span aria-hidden="true">↗</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <p
                                id="wst-search-empty"
                                class="small wst-muted mt-3"
                                @if ($serviceList->isNotEmpty()) hidden @endif
                            >
                                No matching services found.
                                <a href="{{ $contactUrl }}">Ask our team</a>.
                            </p>
                        </div>

                        <div class="wst-sidebar-box wst-consult">
                            <span class="wst-eyebrow">Need guidance?</span>
                            <h3 class="h5">Let’s understand your requirements</h3>
                            <p>
                                Share your business type, required features,
                                existing setup and preferred timeline.
                            </p>
                            

                              <button id="open-contact-popup" type="button" class="btn btn-primary"
                        aria-haspopup="dialog" aria-controls="contactFormModal">
                         Request a Project Quote
                        </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section id="service-process" class="wst-section wst-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="wst-eyebrow">From requirement to delivery</span>
                <h2 class="wst-heading">How the process works</h2>
            </div>

            <div class="row">
                @foreach ($process as $step)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="wst-card">
                            <span class="wst-card-number">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cost and quotation guidance --}}
    <section id="project-cost" class="wst-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="wst-eyebrow">Pricing clarity</span>
                    <h2 class="wst-heading">
                        What determines the cost of {{ $serviceName }}?
                    </h2>
                    <p class="wst-muted">
                        The quotation depends on the work required.
                        Share your requirements so the proposed scope
                        and costs can be discussed before starting.
                    </p>
                    

                      <button id="open-contact-popup" type="button" class="btn btn-primary"
                        aria-haspopup="dialog" aria-controls="contactFormModal">
                      Request a Project Quote
                        </button>
                </div>

                <div class="col-lg-6">
                    <div class="wst-card">
                        <h3>Details to share for a useful quotation</h3>
                        <ul class="wst-checklist">
                            <li>Your business goals and target audience.</li>
                            <li>The features, pages or deliverables required.</li>
                            <li>Your current website, software or existing assets.</li>
                            <li>Any integrations or third-party tools involved.</li>
                            <li>Preferred timeline and available budget.</li>
                            <li>Maintenance, training and support expectations.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Related services --}}
    @if ($relatedServices->isNotEmpty())
        <section class="wst-section wst-soft">
            <div class="container">
                <span class="wst-eyebrow">Explore more</span>
                <h2 class="wst-heading mb-4">
                    Related services for your business
                </h2>

                <div class="row">
                    @foreach ($relatedServices as $item)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <a
                                class="wst-related"
                                href="{{ route('child.details', [
                                    'slug' => $categorySlug,
                                    'mslug' => $item->service_slug,
                                ]) }}"
                            >
                                <h3>{{ $item->name }}</h3>
                                <span class="text-primary small">
                                    Explore service →
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- FAQ: native HTML works without JavaScript --}}
    @if (count($faqs))
        <section id="service-faq" class="wst-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="text-center mb-5">
                            <span class="wst-eyebrow">Questions answered</span>
                            <h2 class="wst-heading">
                                Frequently asked questions
                            </h2>
                            <p class="wst-muted">
                                Learn more about {{ $serviceName }}.
                            </p>
                        </div>

                        @foreach ($faqs as $faq)
                            <details class="wst-faq">
                                <summary>{{ $faq['question'] }}</summary>
                                <div class="wst-faq-answer">{{ $faq['answer'] }}</div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Final CTA --}}
    <section class="wst-section">
        <div class="container">
            <div class="wst-cta">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="h3 mb-3">
                            Have a project in mind?
                        </h2>
                        <p class="mb-lg-0">
                            Tell us what you need from {{ $serviceName }}.
                            Start with a conversation about your goals,
                            scope and next steps.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ $contactUrl }}" class="wst-button">
                            Talk to Our Team →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="application/ld+json">
{!! json_encode(
    $schema,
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
    function initServiceSearch() {
        const input = document.getElementById('wst-service-search');
        const list = document.getElementById('wst-service-list');
        const status = document.getElementById('wst-search-status');
        const empty = document.getElementById('wst-search-empty');

        if (!input || !list || !status || !empty) return;

        const items = Array.from(
            list.querySelectorAll('[data-service-name]')
        );

        function filterServices() {
            const query = input.value.trim().toLocaleLowerCase();
            let matches = 0;

            items.forEach(function (item) {
                const name = (
                    item.dataset.serviceName || ''
                ).toLocaleLowerCase();

                const visible = name.includes(query);

                item.hidden = !visible;

                if (visible) matches++;
            });

            status.textContent = matches + (
                matches === 1 ? ' service found' : ' services found'
            );

            empty.hidden = matches > 0;
        }

        input.addEventListener('input', filterServices);
        filterServices();
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initServiceSearch,
            { once: true }
        );
    } else {
        initServiceSearch();
    }
})();
</script>



@endsection