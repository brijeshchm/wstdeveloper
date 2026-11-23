@extends('site.layouts.app')

@section('title', 'Careers | Web Solution Technology - Join Our Team')

@section('description', 'Explore careers in web development, software, design and digital marketing at Web Solution Technology. Learn about our team and how to apply.')

@section('content')
    @php
        $benefits = [
            'Work on real-world technology and digital projects.',
            'Learn and work with modern technologies and development tools.',
            'Develop your technical and professional skills.',
            'Collaborate with experienced team members.',
            'Work on projects for businesses across different industries.',
            'Take responsibility and grow within the organization.',
            'Be part of a supportive and professional working environment.',
        ];

        $careerAreas = [
            'Web Development',
            'Software Development',
            'Website Design',
            'PHP & Laravel Development',
            'Mobile App Development',
            'SEO & Digital Marketing',
            'Social Media Marketing (SMO)',
            'Content Writing',
            'eCommerce Development',
            'UI/UX Design',
            'Business Development',
            'Customer Support',
        ];

        $applicationUrl = 'mailto:hr@websolutiontechnology.com?subject='
            . rawurlencode('Career Application');
    @endphp

    <section
        class="page-title-section bg-img cover-background mx-lg-1-6 mx-xl-2-5 mx-xxl-2-9 left-overlay-dark"
        data-overlay-dark="8"
        data-background="{{ asset('site/img/banner/page-title.jpg') }}"
        style="background-image: url('{{ asset('site/img/banner/page-title.jpg') }}');"
        aria-labelledby="careers-title"
    >
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 text-center">
                    <h1 id="careers-title" class="text-white">
                        Careers
                    </h1>

                    <p class="mx-auto mb-0 text-white" style="max-width: 760px;">
                        Build your career with a growing technology company
                        and become part of a team that creates practical
                        digital solutions for businesses.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" aria-labelledby="join-team-title">
        <div class="container">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Careers
                    </li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-lg-12">
                    <div class="mb-5">
                        <h2 id="join-team-title" class="mb-3">
                            Join Our Growing Team
                        </h2>

                        <p>
                            At Web Solution Technology, we believe that talented
                            and motivated people are the foundation of a
                            successful technology company. We provide an
                            environment where team members can learn new skills,
                            share ideas, work on real-world projects, and grow
                            professionally.
                        </p>

                        <p class="mb-0">
                            If you are passionate about technology, creativity,
                            problem-solving, and delivering quality work, we
                            would love to hear from you. Whether you are an
                            experienced professional or starting your career,
                            we welcome interest across different areas of
                            technology and digital services.
                        </p>
                    </div>

                    <div class="mb-5 rounded border bg-light p-4">
                        <h2 class="mb-4">Why Build Your Career With Us?</h2>

                        <ul class="mb-0 ps-3">
                            @foreach ($benefits as $benefit)
                                <li class="{{ !$loop->last ? 'mb-2' : '' }}">
                                    {{ $benefit }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h2 class="mb-3">Explore Career Opportunities</h2>

                        <p>
                            We welcome talented professionals and freshers who
                            are interested in building a career in technology
                            and digital services. Depending on our current
                            requirements, opportunities may be available in
                            the following areas.
                        </p>

                        <ul class="row list-unstyled mb-0">
                            @foreach ($careerAreas as $area)
                                <li class="col-sm-6 col-lg-4 mb-3">
                                    <div class="h-100 rounded border bg-white p-3">
                                        <span aria-hidden="true" class="text-primary me-2">
                                            ✓
                                        </span>
                                        {{ $area }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <p class="small text-muted mb-0">
                            These are areas of interest, not a list of confirmed
                            vacancies. Contact us for current openings.
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="h-100 rounded border p-4">
                                <h2 class="h3 mb-3">
                                    Learning and Professional Growth
                                </h2>

                                <p>
                                    Technology is constantly changing, and we
                                    encourage our team members to continue
                                    learning. Employees get opportunities to work
                                    on different types of projects, understand
                                    new technologies, improve their
                                    problem-solving skills, and gain practical
                                    experience.
                                </p>

                                <p class="mb-0">
                                    We believe career growth comes from learning,
                                    teamwork, responsibility, and consistent
                                    effort. Our goal is to help employees develop
                                    their strengths and contribute meaningfully
                                    to the success of our clients and company.
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="h-100 rounded border p-4">
                                <h2 class="h3 mb-3">Our Work Culture</h2>

                                <p>
                                    We value teamwork, responsibility,
                                    communication, creativity, and a commitment
                                    to quality. Every team member contributes to
                                    the work we deliver, and we encourage people
                                    to share ideas and take initiative.
                                </p>

                                <p class="mb-0">
                                    Our work culture focuses on professional
                                    development while maintaining a positive
                                    and collaborative environment. When people
                                    have the opportunity to learn and contribute,
                                    both employees and the organization can grow
                                    together.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div id="how-to-apply" class="my-4 rounded bg-light p-4 p-md-5">
                        <h2 class="mb-3">How to Apply</h2>

                        <p>
                            Send your updated resume along with the position
                            you are interested in. Our team will review your
                            profile and contact you if your skills and experience
                            match our current requirements.
                        </p>

                        <p class="mb-4">
                            <strong>Email:</strong>
                            <a
                                href="{{ $applicationUrl }}"
                                class="text-break"
                            >
                                hr@websolutiontechnology.com
                            </a>
                        </p>

                        <a
                            href="{{ $applicationUrl }}"
                            class="btn btn-primary px-4 py-3"
                        >
                            Apply by Email
                        </a>
                    </div>

                    <div class="mt-5">
                        <h2 class="mb-3">Start Your Career Journey With Us</h2>

                        <p class="mb-0">
                            A career at Web Solution Technology can provide an
                            opportunity to work on meaningful digital projects,
                            develop practical skills, and grow alongside an
                            experienced technology team. If you are ready to
                            learn, contribute, and take the next step in your
                            professional journey, we invite you to explore
                            opportunities with us.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection