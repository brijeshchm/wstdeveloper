@extends('site.layouts.app')

@section('title', 'Portfolio | Web Solution Technology')

@section('keywords', 'website development portfolio, software development projects, web design portfolio, admin panels, SEO projects, Web Solution Technology')

@section('description', 'Explore website development, admin panel and SEO projects from Web Solution Technology. Browse our portfolio and discuss your next digital project.')

@section('content')
@php
    $projects = [
        [
            'title' => 'Oral Health',
            'category' => 'Website Development',
            'image' => 'site/img/portfolio/oral Health.PNG',
            'label' => 'Healthcare',
        ],
        [
            'title' => 'DJ Music',
            'category' => 'Website Development',
            'image' => 'site/img/portfolio/song-websolutiontechnology.jpg',
            'label' => 'Music & Entertainment',
        ],
        [
            'title' => 'Leads Management',
            'category' => 'Admin Panels',
            'image' => 'site/img/portfolio/client-leads.jpg',
            'label' => 'Business Operations',
        ],
        [
            'title' => 'Rent Space',
            'category' => 'Website Development',
            'image' => 'site/img/portfolio/bizydesk.png',
            'label' => 'Coworking Spaces',
        ],
        [
            'title' => 'IT Company',
            'category' => 'Website Development',
            'image' => 'site/img/portfolio/it company.PNG',
            'label' => 'Technology',
        ],
        [
            'title' => 'Mecci Engineers',
            'category' => 'SEO',
            'image' => 'site/img/portfolio/Mecci Engineers.PNG',
            'label' => 'Engineering',
        ],
        [
            'title' => 'Labs Test',
            'category' => 'Website Development',
            'image' => 'site/img/portfolio/portfolio_02.jpg',
            'label' => 'Healthcare',
        ],
        [
            'title' => 'Leads Portal',
            'category' => 'Admin Panels',
            'image' => 'site/img/portfolio/portfolio_04.jpg',
            'label' => 'Business Operations',
        ],
    ];

    $projectCategories = collect($projects)
        ->pluck('category')
        ->unique()
        ->values();

    $featuredProject = $projects[0];
@endphp

<style>
    .wsp {
        --wsp-blue: #2563eb;
        --wsp-ink: #13213b;
        --wsp-muted: #64748b;
        --wsp-border: #e2e8f0;
        color: var(--wsp-ink);
        background: #fff;
    }

    .wsp *,
    .wsp *::before,
    .wsp *::after {
        box-sizing: border-box;
    }

    .wsp section {
        padding: 0;
    }

    .wsp .wsp-section {
        padding: 76px 0;
    }

    .wsp .wsp-hero {
        padding: 36px 0 70px;
        color: #fff;
        background:
            radial-gradient(circle at 85% 20%, #2563eb45, transparent 45%),
            linear-gradient(125deg, #0b1426, #15345d);
    }

    .wsp-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        list-style: none;
        padding: 0;
        margin: 0 0 42px;
        font-size: 13px;
        color: #cbd5e1;
    }

    .wsp-breadcrumb a {
        color: #bfdbfe;
    }

    .wsp-breadcrumb li + li::before {
        content: "/";
        margin-right: 12px;
        color: #94a3b8;
    }

    .wsp-label {
        display: inline-block;
        margin-bottom: 16px;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .wsp-hero .wsp-label {
        color: #93c5fd;
    }

    .wsp .wsp-title {
        color: #fff;
        font-size: clamp(36px, 4.8vw, 60px);
        line-height: 1.12;
        letter-spacing: -.035em;
        margin-bottom: 22px;
    }

    .wsp-title span {
        color: #93c5fd;
    }

    .wsp-hero-description {
        max-width: 600px;
        color: #cbd5e1;
        font-size: 17px;
        line-height: 1.85;
    }

    .wsp-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .wsp-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 48px;
        padding: 13px 22px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .wsp-button:hover {
        color: #fff;
        background: #1d4ed8;
        transform: translateY(-2px);
    }

    .wsp-button-outline {
        background: transparent;
        border-color: #ffffff40;
    }

    .wsp-button-outline:hover {
        background: #ffffff10;
    }

    .wsp-feature {
        margin-left: 24px;
        padding: 12px;
        border-radius: 22px;
        background: #ffffff0a;
        border: 1px solid #ffffff25;
    }

    .wsp-browser {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 6px 16px;
    }

    .wsp-browser span {
        width: 8px;
        height: 8px;
        background: #ffffff55;
        border-radius: 50%;
    }

    .wsp-feature img {
        display: block;
        width: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        object-position: top;
        border-radius: 12px;
    }

    .wsp-feature-caption {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        padding: 16px 6px 4px;
        color: #e2e8f0;
        font-size: 13px;
    }

    .wsp-feature-caption small {
        color: #93c5fd;
    }

    .wsp-heading {
        font-size: clamp(28px, 3vw, 38px);
        line-height: 1.25;
        letter-spacing: -.025em;
        margin-bottom: 14px;
    }

    .wsp-description {
        color: #64748b;
        line-height: 1.8;
    }

    .wsp-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        padding: 22px;
        margin: 30px 0 16px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #f8fafc;
    }

    .wsp-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .wsp-filter {
        padding: 10px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #fff;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .wsp-filter[aria-pressed="true"] {
        color: #fff;
        background: #2563eb;
        border-color: #2563eb;
    }

    .wsp-search-wrap {
        flex: 1;
        max-width: 320px;
        min-width: 200px;
    }

    .wsp-search {
        width: 100%;
        min-height: 44px;
        padding: 11px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #fff;
        color: #13213b;
        font-size: 14px;
    }

    .wsp-count {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 24px;
    }

    .wsp-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #fff;
        transition: transform .25s, box-shadow .25s, border-color .25s;
    }

    .wsp-card:hover {
        transform: translateY(-5px);
        border-color: #93c5fd;
        box-shadow: 0 18px 45px #0f172a0d;
    }

    .wsp-preview {
        position: relative;
        display: block;
        width: 100%;
        padding: 0;
        border: 0;
        background: #eef2f7;
        text-align: left;
        cursor: zoom-in;
        overflow: hidden;
        aspect-ratio: 16 / 10;
    }

    .wsp-preview img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        transition: transform .4s;
    }

    .wsp-preview:hover img {
        transform: scale(1.04);
    }

    .wsp-preview-label {
        position: absolute;
        right: 14px;
        bottom: 14px;
        padding: 7px 11px;
        border-radius: 999px;
        background: #ffffffed;
        color: #1e293b;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 2px 12px #0f172a15;
    }

    .wsp-card-content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .wsp-category {
        color: #2563eb;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        margin-bottom: 10px;
    }

    .wsp-card h3 {
        color: #13213b;
        font-size: 22px;
        line-height: 1.35;
        margin-bottom: 16px;
    }

    .wsp-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-top: 1px solid #edf2f7;
        padding-top: 16px;
        margin-top: auto;
        color: #64748b;
        font-size: 12px;
    }

    .wsp-view-button {
        border: 0;
        padding: 0;
        background: transparent;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .wsp-empty {
        text-align: center;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 40px 20px;
        background: #f8fafc;
    }

    .wsp-empty p {
        color: #64748b;
    }

    .wsp-cta {
        padding: 42px;
        border-radius: 24px;
        background: linear-gradient(125deg, #11264a, #1d4ed8);
        color: #fff;
    }

    .wsp-cta h2 {
        color: #fff;
        font-size: clamp(26px, 3vw, 36px);
        line-height: 1.3;
    }

    .wsp-cta p {
        color: #dbeafe;
        line-height: 1.8;
    }

    .wsp [hidden] {
        display: none !important;
    }

    .wsp a:focus-visible,
    .wsp button:focus-visible,
    .wsp input:focus-visible,
    .wsp-dialog button:focus-visible {
        outline: 3px solid #60a5fa;
        outline-offset: 4px;
    }

    .wsp-dialog {
        width: min(1100px, calc(100% - 32px));
        max-height: 90vh;
        margin: auto;
        padding: 0;
        border: 0;
        border-radius: 18px;
        background: #fff;
        color: #13213b;
        box-shadow: 0 30px 100px #00000040;
        overflow: auto;
    }

    .wsp-dialog::backdrop {
        background: #071020d9;
    }

    .wsp-dialog-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .wsp-dialog-header h2 {
        margin: 0;
        color: #13213b;
        font-size: 20px;
    }

    .wsp-dialog-category {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .wsp-dialog-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #13213b;
        font-size: 26px;
        cursor: pointer;
    }

    .wsp-dialog-image-wrap {
        padding: 16px;
        background: #f1f5f9;
    }

    .wsp-dialog-image {
        display: block;
        width: 100%;
        height: auto;
        margin: auto;
        border-radius: 8px;
    }

    @media (max-width: 991px) {
        .wsp-feature {
            margin: 32px 0 0;
        }

        .wsp .wsp-section {
            padding: 50px 0;
        }
    }

    @media (max-width: 575px) {
        .wsp-toolbar {
            padding: 16px;
        }

        .wsp-search-wrap {
            max-width: none;
            width: 100%;
        }

        .wsp-filter {
            padding: 9px 12px;
            font-size: 12px;
        }

        .wsp-cta {
            padding: 26px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .wsp * {
            transition: none !important;
        }

        .wsp-card:hover {
            transform: none;
        }
    }
</style>

<div class="wsp" id="wsp-portfolio">
    {{-- Hero --}}
    <section class="wsp-hero">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="wsp-breadcrumb">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li aria-current="page">Portfolio</li>
                </ol>
            </nav>

            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="wsp-label">Selected projects</span>

                    <h1 class="wsp-title">
                        Ideas brought to life
                        <span>through digital work.</span>
                    </h1>

                    <p class="wsp-hero-description">
                        Explore our website, admin panel and SEO portfolio.
                        Browse project previews across different business
                        requirements and industries.
                    </p>

                    <div class="wsp-actions">
                        <a href="#wsp-projects" class="wsp-button">
                            Explore Projects ↓
                        </a>

                        <a
                            href="{{ route('contact-us') }}"
                            class="wsp-button wsp-button-outline"
                        >
                            Discuss Your Project ↗
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="wsp-feature">
                        <div class="wsp-browser" aria-hidden="true">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                        <img
                            src="{{ asset($featuredProject['image']) }}"
                            alt="{{ $featuredProject['title'] }} project preview"
                            width="800"
                            height="500"
                            fetchpriority="high"
                            decoding="async"
                        >

                        <div class="wsp-feature-caption">
                            <strong>{{ $featuredProject['title'] }}</strong>
                            <small>{{ $featuredProject['category'] }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Portfolio --}}
    <section id="wsp-projects" class="wsp-section">
        <div class="container">
            <span class="wsp-label">Our portfolio</span>

            <h2 class="wsp-heading">
                Explore the work behind the ideas.
            </h2>

            <p class="wsp-description">
                Filter by project type or search for a project.
                Select a preview to see the larger image.
            </p>

            <div class="wsp-toolbar">
                <div
                    class="wsp-filters"
                    role="group"
                    aria-label="Filter projects by category"
                >
                    <button
                        type="button"
                        class="wsp-filter"
                        data-wsp-filter="all"
                        aria-pressed="true"
                        aria-controls="wsp-project-grid"
                    >
                        All Projects
                    </button>

                    @foreach ($projectCategories as $category)
                        <button
                            type="button"
                            class="wsp-filter"
                            data-wsp-filter="{{ $category }}"
                            aria-pressed="false"
                            aria-controls="wsp-project-grid"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </div>

                <div class="wsp-search-wrap">
                    <label
                        for="wsp-project-search"
                        class="d-block small mb-1"
                    >
                        Search projects
                    </label>

                    <input
                        type="search"
                        id="wsp-project-search"
                        class="wsp-search"
                        placeholder="Project, category or industry..."
                        autocomplete="off"
                        aria-controls="wsp-project-grid"
                    >
                </div>
            </div>

            <p
                id="wsp-result-count"
                class="wsp-count"
                role="status"
                aria-live="polite"
            >
                {{ count($projects) }} projects
            </p>

            <div id="wsp-project-grid" class="row">
                @foreach ($projects as $project)
                    <div
                        class="col-md-6 col-xl-4 mb-4"
                        data-wsp-project
                        data-category="{{ $project['category'] }}"
                        data-search="{{ $project['title'] . ' ' . $project['category'] . ' ' . $project['label'] }}"
                    >
                        <article class="wsp-card">
                            <button
                                type="button"
                                class="wsp-preview"
                                data-wsp-preview
                                data-image="{{ asset($project['image']) }}"
                                data-title="{{ $project['title'] }}"
                                data-category="{{ $project['category'] }}"
                                aria-label="View {{ $project['title'] }} project image"
                                aria-haspopup="dialog"
                                aria-controls="wsp-project-dialog"
                            >
                                <img
                                    src="{{ asset($project['image']) }}"
                                    alt="{{ $project['title'] }} project screenshot"
                                    width="640"
                                    height="400"
                                    loading="lazy"
                                    decoding="async"
                                >

                                <span class="wsp-preview-label" aria-hidden="true">
                                    Expand preview ↗
                                </span>
                            </button>

                            <div class="wsp-card-content">
                                <span class="wsp-category">
                                    {{ $project['category'] }}
                                </span>

                                <h3>{{ $project['title'] }}</h3>

                                <div class="wsp-card-footer">
                                    <span>{{ $project['label'] }}</span>

                                    <button
                                        type="button"
                                        class="wsp-view-button"
                                        data-wsp-preview
                                        data-image="{{ asset($project['image']) }}"
                                        data-title="{{ $project['title'] }}"
                                        data-category="{{ $project['category'] }}"
                                        aria-label="View {{ $project['title'] }} preview"
                                        aria-haspopup="dialog"
                                        aria-controls="wsp-project-dialog"
                                    >
                                        View Preview ↗
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div id="wsp-no-results" class="wsp-empty" hidden>
                <h3 class="h5">No matching projects found</h3>

                <p>
                    Try another keyword or reset the filters.
                </p>

                <button
                    type="button"
                    id="wsp-reset-filters"
                    class="wsp-button"
                >
                    Show All Projects
                </button>
            </div>
        </div>
    </section>

    {{-- Contact CTA --}}
    <section class="wsp-section">
        <div class="container">
            <div class="wsp-cta">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="mb-3">
                            Have something in mind for your business?
                        </h2>

                        <p class="mb-lg-0">
                            Share your goals, references and requirements.
                            Let’s discuss the right approach for your project.
                        </p>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <a
                            href="{{ route('contact-us') }}"
                            class="wsp-button"
                        >
                            Start a Conversation ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Accessible image preview --}}
<dialog
    id="wsp-project-dialog"
    class="wsp-dialog"
    aria-labelledby="wsp-dialog-title"
>
    <div class="wsp-dialog-header">
        <div>
            <h2 id="wsp-dialog-title">Project preview</h2>
            <p id="wsp-dialog-category" class="wsp-dialog-category"></p>
        </div>

        <button
            type="button"
            id="wsp-dialog-close"
            class="wsp-dialog-close"
            aria-label="Close project preview"
            autofocus
        >
            <span aria-hidden="true">×</span>
        </button>
    </div>

    <div class="wsp-dialog-image-wrap">
        <img
            id="wsp-dialog-image"
            class="wsp-dialog-image"
            alt=""
        >
    </div>
</dialog>

<script>
(function () {
    function initPortfolio() {
        const root = document.getElementById('wsp-portfolio');

        if (!root || root.dataset.initialized === 'true') return;

        root.dataset.initialized = 'true';

        const search = root.querySelector('#wsp-project-search');
        const filters = Array.from(
            root.querySelectorAll('[data-wsp-filter]')
        );
        const projects = Array.from(
            root.querySelectorAll('[data-wsp-project]')
        );
        const resultCount = root.querySelector('#wsp-result-count');
        const noResults = root.querySelector('#wsp-no-results');
        const reset = root.querySelector('#wsp-reset-filters');

        let activeCategory = 'all';

        function updateProjects() {
            const words = search.value
                .trim()
                .toLocaleLowerCase()
                .split(/\s+/)
                .filter(Boolean);

            let visible = 0;

            projects.forEach(function (project) {
                const text = (
                    project.dataset.search || ''
                ).toLocaleLowerCase();

                const categoryMatches =
                    activeCategory === 'all' ||
                    project.dataset.category === activeCategory;

                const searchMatches = words.every(function (word) {
                    return text.includes(word);
                });

                const show = categoryMatches && searchMatches;

                project.hidden = !show;

                if (show) visible++;
            });

            resultCount.textContent =
                visible + (visible === 1 ? ' project' : ' projects');

            noResults.hidden = visible > 0;

            filters.forEach(function (button) {
                button.setAttribute(
                    'aria-pressed',
                    String(button.dataset.wspFilter === activeCategory)
                );
            });
        }

        filters.forEach(function (button) {
            button.addEventListener('click', function () {
                activeCategory = button.dataset.wspFilter;
                updateProjects();
            });
        });

        search.addEventListener('input', updateProjects);

        reset.addEventListener('click', function () {
            activeCategory = 'all';
            search.value = '';
            updateProjects();
            search.focus();
        });

        const dialog = document.getElementById('wsp-project-dialog');
        const image = document.getElementById('wsp-dialog-image');
        const title = document.getElementById('wsp-dialog-title');
        const category = document.getElementById('wsp-dialog-category');
        const close = document.getElementById('wsp-dialog-close');

        let trigger = null;
        let previousOverflow = '';

        root.querySelectorAll('[data-wsp-preview]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (typeof dialog.showModal !== 'function') {
                    window.location.assign(button.dataset.image);
                    return;
                }

                trigger = button;

                image.src = button.dataset.image;
                image.alt = button.dataset.title + ' project screenshot';
                title.textContent = button.dataset.title;
                category.textContent = button.dataset.category;

                previousOverflow = document.body.style.overflow;
                dialog.showModal();
                document.body.style.overflow = 'hidden';
            });
        });

        close.addEventListener('click', function () {
            dialog.close();
        });

        dialog.addEventListener('click', function (event) {
            if (event.target !== dialog) return;

            const bounds = dialog.getBoundingClientRect();

            if (
                event.clientX < bounds.left ||
                event.clientX > bounds.right ||
                event.clientY < bounds.top ||
                event.clientY > bounds.bottom
            ) {
                dialog.close();
            }
        });

        dialog.addEventListener('close', function () {
            document.body.style.overflow = previousOverflow;
            image.removeAttribute('src');

            if (trigger && document.contains(trigger)) {
                trigger.focus();
            }
        });

        updateProjects();
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initPortfolio,
            { once: true }
        );
    } else {
        initPortfolio();
    }
})();
</script>
@endsection