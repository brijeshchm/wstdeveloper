@extends('site.layouts.app')

@section('title', 'About Us | Web Solution Technology')

@section('keywords', 'Web Solution Technology, about us, website development, software development, IT services, digital marketing')

@section('description', 'Meet Web Solution Technology, an Indian technology company founded in 2019. Explore our development services, approach, expertise and team.')

@section('content')
@php
    $capabilities = [
        [
            'number' => '01',
            'title' => 'Web & Software Development',
            'description' => 'Business websites, custom applications and backend systems built around your requirements.',
            'tags' => ['PHP', 'Laravel', 'Node.js', 'Python'],
        ],
        [
            'number' => '02',
            'title' => 'Website & UI/UX Design',
            'description' => 'Responsive interfaces that help people navigate, understand and use your digital products.',
            'tags' => ['Responsive Design', 'UI/UX', 'Graphic Design'],
        ],
        [
            'number' => '03',
            'title' => 'eCommerce Solutions',
            'description' => 'Online storefronts, catalogue management and integrations for your selling workflow.',
            'tags' => ['Magento', 'OpenCart', 'Integrations'],
        ],
        [
            'number' => '04',
            'title' => 'Mobile App Development',
            'description' => 'Mobile applications connected to the services and workflows your business needs.',
            'tags' => ['Android', 'APIs', 'User Experience'],
        ],
        [
            'number' => '05',
            'title' => 'SEO & Digital Marketing',
            'description' => 'Search visibility, content and digital campaigns aligned with your audience and business goals.',
            'tags' => ['SEO', 'Content', 'Social Media'],
        ],
        [
            'number' => '06',
            'title' => 'Cloud & Application Support',
            'description' => 'Deployment planning, application maintenance and technical support for existing systems.',
            'tags' => ['Cloud', 'Maintenance', 'Databases'],
        ],
    ];

    $values = [
        [
            'title' => 'Understand the business',
            'description' => 'Start with your users, priorities and the problem you want to solve.',
        ],
        [
            'title' => 'Keep the scope clear',
            'description' => 'Agree on deliverables, dependencies and review stages before development.',
        ],
        [
            'title' => 'Communicate throughout',
            'description' => 'Use clear discussions and feedback to keep project decisions aligned.',
        ],
        [
            'title' => 'Build for continued use',
            'description' => 'Consider maintainability, usability and future requirements alongside delivery.',
        ],
    ];

    $process = [
        [
            'title' => 'Discover',
            'description' => 'Understand your goals, current setup, audience and project requirements.',
        ],
        [
            'title' => 'Plan & Design',
            'description' => 'Define the scope, user journeys, proposed solution and delivery milestones.',
        ],
        [
            'title' => 'Develop & Test',
            'description' => 'Build the agreed features and review functionality, usability and compatibility.',
        ],
        [
            'title' => 'Launch & Support',
            'description' => 'Prepare deployment, handover and the support arrangements agreed for your project.',
        ],
    ];

    $maintenance = [
        'Bug investigation and fixes',
        'Performance improvements',
        'Security and compatibility updates',
        'Feature enhancements',
        'Database maintenance',
        'Monitoring and logging',
        'Documentation updates',
        'User and technical support',
    ];

    $team = [
        [
            'name' => 'Avdesh Raturi',
            'role' => 'Sr. Web Designer',
            'image' => 'site/img/team/avdesh-raturi.jpg',
            'linkedin' => null,
        ],
        [
            'name' => 'Brijesh Chauhan',
            'role' => 'Sr. Software Developer',
            'image' => 'site/img/team/brijesh-chauhan.jpg',
            'linkedin' => 'https://www.linkedin.com/in/brijeshdeveloper/',
        ],
        [
            'name' => 'Jitendra Singh',
            'role' => 'Sr. Full Stack Developer',
            'image' => 'site/img/team/jitendra-singh.jpg',
            'linkedin' => null,
        ],
        [
            'name' => 'Saurabh Sharma',
            'role' => 'Sr. Software Tester',
            'image' => 'site/img/team/saurabh_sharma.jpg',
            'linkedin' => null,
        ],
        [
            'name' => 'Shilpa',
            'role' => 'Sr. HR',
            'image' => 'site/img/team/shilpa.jpg',
            'linkedin' => null,
        ],
        [
            'name' => 'Mahendra Verma',
            'role' => 'Sr. Sales Marketing',
            'image' => 'site/img/team/team-member-1.jpg',
            'linkedin' => null,
        ],
        [
            'name' => 'Anuj Kumar Singh',
            'role' => 'Sr. Frontend Developer',
            'image' => 'site/img/team/anuj-singh.jpeg',
            'linkedin' => 'https://www.linkedin.com/in/anujsingh1504/',
        ],
    ];
@endphp

<style>
    .wsa {
        --wsa-ink: #12213b;
        --wsa-blue: #2563eb;
        --wsa-muted: #64748b;
        --wsa-border: #e2e8f0;
        color: var(--wsa-ink);
        background: #fff;
    }

    .wsa *,
    .wsa *::before,
    .wsa *::after {
        box-sizing: border-box;
    }

    .wsa section {
        padding: 0;
    }

    .wsa .wsa-section {
        padding: 80px 0;
    }

    .wsa .wsa-soft {
        background: #f5f8fc;
    }

    .wsa .wsa-muted {
        color: var(--wsa-muted);
    }

    .wsa p {
        line-height: 1.8;
    }

    .wsa .wsa-hero {
        padding: 38px 0 76px;
        background:
            radial-gradient(circle at 85% 20%, #2563eb40, transparent 45%),
            linear-gradient(125deg, #0a1326, #16345d);
        color: #fff;
        overflow: hidden;
    }

    .wsa-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        list-style: none;
        margin: 0 0 48px;
        padding: 0;
        color: #cbd5e1;
        font-size: 13px;
    }

    .wsa-breadcrumb a {
        color: #bfdbfe;
    }

    .wsa-breadcrumb li + li::before {
        content: "/";
        margin-right: 12px;
        color: #94a3b8;
    }

    .wsa-label {
        display: inline-block;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
        margin-bottom: 16px;
    }

    .wsa-hero .wsa-label {
        color: #93c5fd;
    }

    .wsa .wsa-h1 {
        color: #fff;
        font-size: clamp(36px, 4.8vw, 62px);
        line-height: 1.1;
        letter-spacing: -.04em;
        margin-bottom: 24px;
    }

    .wsa-h1 span {
        color: #93c5fd;
    }

    .wsa-hero-description {
        max-width: 620px;
        color: #cbd5e1;
        font-size: 17px;
    }

    .wsa-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .wsa-button {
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
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background .2s, transform .2s;
    }

    .wsa-button:hover {
        color: #fff;
        background: #1d4ed8;
        transform: translateY(-2px);
    }

    .wsa-button-outline {
        background: transparent;
        border-color: #ffffff45;
    }

    .wsa-button-outline:hover {
        background: #ffffff10;
    }

    .wsa-hero-media {
        position: relative;
        margin-left: 26px;
        padding: 12px;
        border-radius: 26px;
        background: #ffffff0a;
        border: 1px solid #ffffff25;
    }

    .wsa-hero-media img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        border-radius: 18px;
    }

    .wsa-founded {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 18px 8px 6px;
    }

    .wsa-founded strong {
        color: #fff;
        font-size: 24px;
    }

    .wsa-founded span {
        color: #cbd5e1;
        font-size: 13px;
    }

    .wsa-heading {
        font-size: clamp(28px, 3.3vw, 40px);
        line-height: 1.22;
        letter-spacing: -.03em;
        margin-bottom: 20px;
    }

    .wsa-intro-panel {
        border-left: 3px solid #2563eb;
        padding-left: 26px;
    }

    .wsa-card {
        height: 100%;
        background: #fff;
        border: 1px solid var(--wsa-border);
        border-radius: 18px;
        padding: 28px;
    }

    .wsa-card h3 {
        font-size: 21px;
        line-height: 1.4;
        margin-bottom: 14px;
    }

    .wsa-card p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 0;
    }

    .wsa-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 44px;
        width: 44px;
        border-radius: 12px;
        margin-bottom: 22px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 800;
        font-size: 14px;
    }

    .wsa-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 22px;
    }

    .wsa-tags span {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 5px 10px;
        color: #475569;
        font-size: 11px;
    }

    .wsa-capability {
        transition: border-color .2s, transform .2s, box-shadow .2s;
    }

    .wsa-capability:hover {
        transform: translateY(-5px);
        border-color: #93c5fd;
        box-shadow: 0 18px 40px #0f172a09;
    }

    .wsa-dark-panel {
        border-radius: 24px;
        padding: 38px;
        background: #102749;
        color: #fff;
        height: 100%;
    }

    .wsa-dark-panel h2,
    .wsa-dark-panel h3 {
        color: #fff;
    }

    .wsa-dark-panel p {
        color: #cbd5e1;
    }

    .wsa-dark-panel .wsa-label {
        color: #93c5fd;
    }

    .wsa-value {
        display: flex;
        gap: 16px;
        padding: 22px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .wsa-value:first-child {
        padding-top: 0;
    }

    .wsa-value:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .wsa-value-marker {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        color: #2563eb;
        background: #eff6ff;
        font-weight: 800;
    }

    .wsa-value h3 {
        font-size: 18px;
        margin-bottom: 8px;
    }

    .wsa-value p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .wsa-checklist {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .wsa-checklist li {
        display: flex;
        gap: 12px;
        color: #475569;
        font-size: 14px;
        line-height: 1.7;
    }

    .wsa-checklist li::before {
        content: "✓";
        font-weight: 800;
        color: #16a34a;
    }

    .wsa-team-card {
        height: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
    }

    .wsa-team-photo {
        overflow: hidden;
        background: #e2e8f0;
        aspect-ratio: 1 / 1;
    }

    .wsa-team-photo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        transition: transform .4s;
    }

    .wsa-team-card:hover img {
        transform: scale(1.04);
    }

    .wsa-team-info {
        padding: 22px;
    }

    .wsa-team-info h3 {
        font-size: 18px;
        margin-bottom: 6px;
    }

    .wsa-team-info p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .wsa-linkedin {
        display: inline-flex;
        margin-top: 14px;
        color: #2563eb;
        font-weight: 600;
        font-size: 13px;
    }

    .wsa-cta {
        background: linear-gradient(120deg, #11264a, #1d4ed8);
        color: #fff;
        border-radius: 24px;
        padding: 46px;
    }

    .wsa-cta h2 {
        color: #fff;
        font-size: clamp(26px, 3vw, 36px);
        line-height: 1.3;
    }

    .wsa-cta p {
        color: #dbeafe;
    }

    .wsa a:focus-visible {
        outline: 3px solid #60a5fa;
        outline-offset: 4px;
    }

    @media (max-width: 991px) {
        .wsa .wsa-section {
            padding: 50px 0;
        }

        .wsa-hero-media {
            margin: 36px 0 0;
        }

        .wsa .wsa-hero {
            padding-bottom: 50px;
        }
    }

    @media (max-width: 575px) {
        .wsa-checklist {
            grid-template-columns: 1fr;
        }

        .wsa-dark-panel,
        .wsa-card,
        .wsa-cta {
            padding: 24px;
        }

        .wsa-founded {
            align-items: flex-start;
            flex-direction: column;
            gap: 4px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .wsa * {
            transition: none !important;
        }
    }
</style>

<div class="wsa">
    {{-- Hero --}}
    <section class="wsa-hero">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="wsa-breadcrumb">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li aria-current="page">About Us</li>
                </ol>
            </nav>

            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="wsa-label">About Web Solution Technology</span>

                    <h1 class="wsa-h1">
                        Technology built around
                        <span>your business.</span>
                    </h1>

                    <p class="wsa-hero-description">
                        We bring development, design and digital services
                        together to help businesses turn practical ideas
                        into usable digital solutions.
                    </p>

                    <div class="wsa-actions">
                        <a href="{{ route('contact-us') }}" class="wsa-button">
                            Discuss Your Project ↗
                        </a>

                        <a
                            href="{{ route('services.list') }}"
                            class="wsa-button wsa-button-outline"
                        >
                            Explore Our Services
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="wsa-hero-media">
                        <img
                            src="{{ asset('site/img/content/about_01.jpg') }}"
                            alt="Web Solution Technology company overview"
                            width="800"
                            height="600"
                            fetchpriority="high"
                            decoding="async"
                        >

                        <div class="wsa-founded">
                            <strong>Since 2019</strong>
                            <span>Founded on 8 May 2019</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Company introduction --}}
    <section class="wsa-section">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <span class="wsa-label">Who we are</span>
                    <h2 class="wsa-heading">
                        A technology partner for your next stage.
                    </h2>
                </div>

                <div class="col-lg-7">
                    <div class="wsa-intro-panel">
                        <p>
                            <strong>Web Solution Technology</strong> is an
                            Indian IT, consulting and outsourcing company.
                            Founded on 8 May 2019, we work with businesses
                            on websites, software applications, mobile
                            solutions and digital services.
                        </p>

                        <p class="wsa-muted mb-0">
                            Our work brings together design, development,
                            cloud solutions, database management and
                            digital marketing. We focus on understanding
                            each project’s requirements and building a
                            solution that supports its business goals.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission and vision --}}
    <section class="wsa-section wsa-soft">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="wsa-card">
                        <span class="wsa-number" aria-hidden="true">01</span>
                        <h2 class="h3 mb-3">Our Mission</h2>
                        <p>
                            To help businesses use technology to improve
                            operations, solve practical problems and support
                            growth. We aim to deliver thoughtful solutions
                            through clear communication, collaboration and
                            attention to quality.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="wsa-card">
                        <span class="wsa-number" aria-hidden="true">02</span>
                        <h2 class="h3 mb-3">Our Vision</h2>
                        <p>
                            To become a trusted technology partner for
                            businesses seeking useful, maintainable digital
                            solutions, while continuing to improve our skills,
                            processes and understanding of client needs.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="pt-1-6 pt-md-9">
            <div class="position-relative">
                <div class="background-no-repeat position-absolute h-100 w-100 bg-img d-none d-lg-block wow fadeIn" data-wow-delay="200ms" data-background="/site/img/content/why-choose-01.jpg" style="background-image: url(&quot;/site/img/content/why-choose-01.jpg&quot;); visibility: visible; animation-delay: 200ms; animation-name: fadeIn;">
                </div>
                <div class="row g-0 justify-content-end">
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeIn;">
                        <div class="bg-secondary pt-8 pt-lg-14 pt-xxl-18 pb-8 pb-xxl-13 px-2-2 px-xxl-11 position-relative z-index-9 why-chooseus">
                            <div class="me-xxl-15">
                                <div class="section-title left mb-4 white">
                                    <span class="sm-title">Why choose us</span>
                                    <h2 class="h1 mb-0 text-white">We are building a sustainable future</h2>
                                </div>
                                <p class="text-white mb-2-3 opacity9">Tremendous involvement with power departure, land master curement, liaisoning and working with state. An ideal mix of worldwide experience and skill to additional our attention on innovation.</p>
                                <div class="row position-relative mt-n4 z-index-3">
                                    <div class="col-xl-4 col-6 mt-4">
                                        <div class="why-choose-icon">
                                            <img src="/site/img/icons/icon-web-development.png" class="mb-3" alt="...">
                                            <h5 class="mb-0 display-28 text-white">Web Development</h5>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-6 mt-4">
                                        <div class="why-choose-icon">
                                            <img src="/site/img/icons/icon-branding.png" class="mb-3" alt="...">
                                            <h5 class="mb-0 display-28 text-white">Branding Services</h5>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-6 mt-4">
                                        <div class="why-choose-icon">
                                            <img src="/site/img/icons/icon-digital-marketing.png" class="mb-3" alt="...">
                                            <h5 class="mb-0 display-28 text-white">Digital Marketing</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="position-absolute bottom-0 right z-index-1">
                                    <img src="/site/img/bg/bg-07.png" alt="...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    {{-- Capabilities --}}
    <section class="wsa-section">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8">
                    <span class="wsa-label">What we do</span>
                    <h2 class="wsa-heading">
                        Connected expertise. Practical solutions.
                    </h2>
                    <p class="wsa-muted">
                        Explore the areas where our team can support
                        your business and digital projects.
                    </p>
                </div>
            </div>

            <div class="row">
                @foreach ($capabilities as $capability)
                    <div class="col-md-6 col-xl-4 mb-4">
                        <article class="wsa-card wsa-capability">
                            <span class="wsa-number" aria-hidden="true">
                                {{ $capability['number'] }}
                            </span>

                            <h3>{{ $capability['title'] }}</h3>
                            <p>{{ $capability['description'] }}</p>

                            <div class="wsa-tags">
                                @foreach ($capability['tags'] as $tag)
                                    <span>{{ $tag }}</span>
                                @endforeach
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('services.list') }}" class="wsa-button">
                    View Our Services →
                </a>
            </div>
        </div>
    </section>

    {{-- Approach --}}
    <section class="wsa-section wsa-soft">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="wsa-dark-panel">
                        <span class="wsa-label">Our approach</span>
                        <h2 class="wsa-heading">
                            Good technology starts with understanding.
                        </h2>
                        <p>
                            A useful solution needs more than code. It needs
                            a clear problem, an agreed scope and a shared
                            understanding of what success should look like.
                        </p>
                        <a
                            href="{{ route('contact-us') }}"
                            class="wsa-button mt-3"
                        >
                            Tell Us About Your Project
                        </a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="wsa-card">
                        @foreach ($values as $value)
                            <div class="wsa-value">
                                <span class="wsa-value-marker" aria-hidden="true">
                                    {{ $loop->iteration }}
                                </span>
                                <div>
                                    <h3>{{ $value['title'] }}</h3>
                                    <p>{{ $value['description'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Working process --}}
    <section class="wsa-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="wsa-label">How we work</span>
                <h2 class="wsa-heading">
                    A clear path from idea to delivery.
                </h2>
            </div>

            <div class="row">
                @foreach ($process as $step)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="wsa-card">
                            <span class="wsa-number" aria-hidden="true">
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


    {{-- Detailed working process --}}
@php
    $detailedProcess = [
        [
            'title' => 'Contact & Requirement Discussion',
            'description' => 'Contact us by email or through our enquiry page. We follow up to understand your requirements, business goals and the problems you want to solve.',
            'tag' => 'Understand your needs',
        ],
        [
            'title' => 'Business Analysis & Planning',
            'description' => 'We collect and review your requirements, map the proposed solution and prepare relevant wireframes or project mock-ups based on the agreed scope.',
            'tag' => 'Define the solution',
        ],
        [
            'title' => 'Proposal & Agreement',
            'description' => 'We discuss deliverables, pricing, timelines and responsibilities. The agreed terms help establish a clear understanding before work begins.',
            'tag' => 'Agree on the scope',
        ],
        [
            'title' => 'Project Mapping & Management',
            'description' => 'We prepare the development roadmap, organize project milestones and establish a review process to track progress and manage feedback.',
            'tag' => 'Build and review',
        ],
        [
            'title' => 'Launch, Support & Updates',
            'description' => 'After testing and approval, we prepare the launch and handover. Maintenance, updates and additional features follow the support arrangements agreed for your project.',
            'tag' => 'Launch and improve',
        ],
    ];
@endphp

<section
    id="our-process-services"
    class="wsa-section wsa-detailed-process"
    aria-labelledby="wsa-process-title"
>
    <div class="container">
        <div class="wsa-process-heading">
            <span class="wsa-label">How we work</span>

            <h2 id="wsa-process-title" class="wsa-heading">
                Your project. A clear path forward.
            </h2>

            <p>
                From the first conversation to launch and support,
                every stage brings clarity to your project.
            </p>
        </div>

        <ol class="wsa-timeline">
            @foreach ($detailedProcess as $step)
                <li class="wsa-timeline-item">
                    <span class="wsa-timeline-marker" aria-hidden="true">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <article class="wsa-timeline-card">
                        <span class="wsa-timeline-tag">
                            {{ $step['tag'] }}
                        </span>

                        <h3>{{ $step['title'] }}</h3>

                        <p>{{ $step['description'] }}</p>
                    </article>
                </li>
            @endforeach
        </ol>

        <div class="wsa-process-action">
            <p>Ready to discuss your requirements?</p>

            <a href="{{ route('contact-us') }}" class="wsa-button">
                Start a Conversation
                <span aria-hidden="true">↗</span>
            </a>
        </div>
    </div>
</section>

<style>
    .wsa .wsa-detailed-process {
        background: #f5f8fc;
    }

    .wsa-process-heading {
        max-width: 680px;
        margin: 0 auto 48px;
        text-align: center;
    }

    .wsa-process-heading p {
        color: #64748b;
        line-height: 1.8;
    }

    .wsa-timeline {
        position: relative;
        max-width: 1000px;
        margin: 0 auto;
        padding: 0;
        list-style: none;
    }

    .wsa-timeline::before {
        content: "";
        position: absolute;
        top: 28px;
        bottom: 28px;
        left: 50%;
        width: 2px;
        transform: translateX(-50%);
        background: linear-gradient(
            to bottom,
            #93c5fd,
            #2563eb,
            #93c5fd
        );
    }

    .wsa-timeline-item {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr) 76px minmax(0, 1fr);
        align-items: start;
        margin-bottom: 32px;
    }

    .wsa-timeline-item:last-child {
        margin-bottom: 0;
    }

    .wsa-timeline-marker {
        position: relative;
        z-index: 1;
        grid-column: 2;
        grid-row: 1;
        justify-self: center;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        border: 6px solid #f5f8fc;
        border-radius: 50%;
        background: #2563eb;
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 0 0 1px #bfdbfe;
    }

    .wsa-timeline-card {
        position: relative;
        grid-column: 1;
        grid-row: 1;
        padding: 28px;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 28px rgba(15, 23, 42, .035);
        transition: transform .2s, border-color .2s;
    }

    .wsa-timeline-item:nth-child(even) .wsa-timeline-card {
        grid-column: 3;
    }

    .wsa-timeline-card:hover {
        transform: translateY(-3px);
        border-color: #93c5fd;
    }

    .wsa-timeline-tag {
        display: inline-block;
        margin-bottom: 14px;
        padding: 5px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 700;
    }

    .wsa-timeline-card h3 {
        margin: 0 0 12px;
        color: #12213b;
        font-size: 21px;
        line-height: 1.4;
    }

    .wsa-timeline-card p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.85;
    }

    .wsa-process-action {
        margin-top: 42px;
        text-align: center;
    }

    .wsa-process-action p {
        color: #475569;
        margin-bottom: 16px;
    }

    @media (max-width: 767px) {
        .wsa-timeline::before {
            left: 27px;
        }

        .wsa-timeline-item {
            grid-template-columns: 54px minmax(0, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .wsa-timeline-marker {
            grid-column: 1;
        }

        .wsa-timeline-item .wsa-timeline-card,
        .wsa-timeline-item:nth-child(even) .wsa-timeline-card {
            grid-column: 2;
        }

        .wsa-timeline-card {
            padding: 22px;
        }

        .wsa-timeline-card h3 {
            font-size: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .wsa-timeline-card {
            transition: none;
        }

        .wsa-timeline-card:hover {
            transform: none;
        }
    }
</style>
    {{-- Maintenance --}}
    <section class="wsa-section wsa-soft">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <span class="wsa-label">Beyond the launch</span>
                    <h2 class="wsa-heading">
                        Keep your digital systems moving forward.
                    </h2>
                    <p class="wsa-muted mb-0">
                        Existing applications need care as requirements,
                        dependencies and user expectations change. Discuss
                        a maintenance scope suited to your system.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div class="wsa-card">
                        <ul class="wsa-checklist">
                            @foreach ($maintenance as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-dark pb-19">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-9">
                        <div class="section-title text-center mb-1-9 mb-md-2-3 wow fadeIn" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeIn;">
                            <span class="sm-title">Testimonials</span>
                            <h2 class="mb-0 h1 text-white">What Our Clients Say</h2>
                        </div>
                        <div class="position-relative">
                            <div class="testimonial-carousel1 owl-carousel owl-theme wow fadeIn owl-loaded owl-drag" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeIn;">
                                
                                
                                
                            <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(-3864px, 0px, 0px); transition: 1.5s; width: 6763px;"><div class="owl-item cloned" style="width: 966.016px;"><div class="position-relative mt-4">
                                    <img src="/site/img/avatars/avatar-02.jpg" class="rounded-circle mb-3" alt="...">
                                    <p class="mb-1-9 display-25 display-lg-23 text-white">IT solution is the most valuable business resource we have EVER purchased. I am completely blown away. I love your system. It's exactly what I've been looking for. I love business. It really saves me time and effort.</p>
                                    <h4 class="h5 mb-0 text-primary">Gemma Krischock</h4>
                                    <p class="mb-0 text-white">Web Designer</p>
                                </div></div><div class="owl-item cloned" style="width: 966.016px;"><div class="position-relative mt-4">
                                    <img src="/site/img/avatars/avatar-03.jpg" class="rounded-circle mb-3" alt="...">
                                    <p class="mb-1-9 display-25 display-lg-23 text-white">It's the perfect solution for our business. Just what I was looking for. We were treated like royalty. Absolutely wonderful! It really saves me time and effort. business is exactly what our business has been lacking.</p>
                                    <h4 class="h5 mb-0 text-primary">Daniel Hester</h4>
                                    <p class="mb-0 text-white">Web Developer</p>
                                </div></div><div class="owl-item" style="width: 966.016px;"><div class="position-relative mt-4">
                                    <img src="/site/img/avatars/avatar-01.jpg" class="rounded-circle mb-3" alt="...">
                                    <p class="mb-1-9 display-25 display-lg-23 text-white">Man, this thing is getting better and better as I learn more about it. We were treated like royalty. IT solution should be nominated for service of the year. I made back the purchase price in just 48 hours!</p>
                                    <h4 class="h5 mb-0 text-primary">Tyson Perivolaris</h4>
                                    <p class="mb-0 text-white">Intranet Developer</p>
                                </div></div><div class="owl-item" style="width: 966.016px;"><div class="position-relative mt-4">
                                    <img src="/site/img/avatars/avatar-02.jpg" class="rounded-circle mb-3" alt="...">
                                    <p class="mb-1-9 display-25 display-lg-23 text-white">IT solution is the most valuable business resource we have EVER purchased. I am completely blown away. I love your system. It's exactly what I've been looking for. I love business. It really saves me time and effort.</p>
                                    <h4 class="h5 mb-0 text-primary">Gemma Krischock</h4>
                                    <p class="mb-0 text-white">Web Designer</p>
                                </div></div><div class="owl-item active" style="width: 966.016px;"><div class="position-relative mt-4">
                                    <img src="/site/img/avatars/avatar-03.jpg" class="rounded-circle mb-3" alt="...">
                                    <p class="mb-1-9 display-25 display-lg-23 text-white">It's the perfect solution for our business. Just what I was looking for. We were treated like royalty. Absolutely wonderful! It really saves me time and effort. business is exactly what our business has been lacking.</p>
                                    <h4 class="h5 mb-0 text-primary">Daniel Hester</h4>
                                    <p class="mb-0 text-white">Web Developer</p>
                                </div></div><div class="owl-item cloned" style="width: 966.016px;"><div class="position-relative mt-4">
                                    <img src="/site/img/avatars/avatar-01.jpg" class="rounded-circle mb-3" alt="...">
                                    <p class="mb-1-9 display-25 display-lg-23 text-white">Man, this thing is getting better and better as I learn more about it. We were treated like royalty. IT solution should be nominated for service of the year. I made back the purchase price in just 48 hours!</p>
                                    <h4 class="h5 mb-0 text-primary">Tyson Perivolaris</h4>
                                    <p class="mb-0 text-white">Intranet Developer</p>
                                </div></div><div class="owl-item cloned" style="width: 966.016px;"><div class="position-relative mt-4">
                                    <img src="/site/img/avatars/avatar-02.jpg" class="rounded-circle mb-3" alt="...">
                                    <p class="mb-1-9 display-25 display-lg-23 text-white">IT solution is the most valuable business resource we have EVER purchased. I am completely blown away. I love your system. It's exactly what I've been looking for. I love business. It really saves me time and effort.</p>
                                    <h4 class="h5 mb-0 text-primary">Gemma Krischock</h4>
                                    <p class="mb-0 text-white">Web Designer</p>
                                </div></div></div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev"><span class="fa-solid fa-arrow-left-long"></span></button><button type="button" role="presentation" class="owl-next"><span class="fa-solid fa-arrow-right-long"></span></button></div><div class="owl-dots disabled"></div></div>
                            <h6 class="testimonial-quote">“</h6>
                        </div>
                    </div>
                </div>
            </div>
            <img src="/site/img/content/04.png" class="position-absolute top-n10 right" alt="...">
            <img src="/site/img/content/06.png" class="position-absolute bottom-0 left" alt="...">
        </section>



        <section class="pt-0 overflow-visible bg-transparent">
            <div class="container">
                <div class="bg-white mt-n7 p-6 primary-shadow z-index-9 position-relative">
                    <div class="row text-center mt-n1-9">
                        <div class="col-6 col-lg-3 mt-1-9 wow fadeIn" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeIn;">
                            <div class="counter-style2">
                                <h3 class="display-14 display-sm-12 display-lg-10 text-primary"><span class="countup">15</span>k</h3>
                                <span class="fw-bold text-uppercase">Customers</span>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 mt-1-9 wow fadeIn" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeIn;">
                            <div class="counter-style2">
                                <h3 class="display-14 display-sm-12 display-lg-10 text-primary"><span class="countup">78</span>+</h3>
                                <span class="fw-bold text-uppercase">Branches</span>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 mt-1-9 wow fadeIn" data-wow-delay="600ms" style="visibility: visible; animation-delay: 600ms; animation-name: fadeIn;">
                            <div class="counter-style2">
                                <h3 class="display-14 display-sm-12 display-lg-10 text-primary"><span class="countup">3</span>k</h3>
                                <span class="fw-bold text-uppercase">Employees</span>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 mt-1-9 wow fadeIn" data-wow-delay="800ms" style="visibility: visible; animation-delay: 800ms; animation-name: fadeIn;">
                            <div>
                                <h3 class="display-14 display-sm-12 display-lg-10 text-primary"><span class="countup">8</span>+</h3>
                                <span class="fw-bold text-uppercase">Countries</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    {{-- Team --}}
    <section class="wsa-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="wsa-label">People behind the work</span>
                <h2 class="wsa-heading">Meet Our Team</h2>
                <p class="wsa-muted">
                    Design, development, testing and business support
                    working together.
                </p>
            </div>

            <div class="row justify-content-center">
                @foreach ($team as $member)
                    <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                        <article class="wsa-team-card">
                            <div class="wsa-team-photo">
                                <img
                                    src="{{ asset($member['image']) }}"
                                    alt="{{ $member['name'] }}"
                                    width="400"
                                    height="400"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>

                            <div class="wsa-team-info">
                                <h3>{{ $member['name'] }}</h3>
                                <p>{{ $member['role'] }}</p>

                                @if ($member['linkedin'])
                                    <a
                                        href="{{ $member['linkedin'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="wsa-linkedin"
                                        aria-label="{{ $member['name'] }} on LinkedIn (opens in a new tab)"
                                    >
                                        LinkedIn ↗
                                    </a>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Careers --}}
    <section class="wsa-section wsa-soft">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="wsa-label">Grow with us</span>
                    <h2 class="wsa-heading">Build your next chapter.</h2>
                    <p class="wsa-muted mb-lg-0">
                        Interested in development, design or digital services?
                        Learn about our work culture and how to apply.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('careers') }}" class="wsa-button">
                        Explore Careers →
                    </a>
                </div>
            </div>
        </div>
    </section>


    

    {{-- Contact --}}
    <section class="wsa-section">
        <div class="container">
            <div class="wsa-cta">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="mb-3">
                            Let’s turn your requirements into a plan.
                        </h2>
                        <p class="mb-lg-0">
                            Share your business goals, current challenges
                            and project ideas with our team.
                        </p>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <a
                            href="{{ route('contact-us') }}"
                            class="wsa-button"
                        >
                            Start a Conversation ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection