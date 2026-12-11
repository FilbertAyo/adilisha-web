<x-landing-layout>
    @push('head')
        <style>
            .team-show-image-wrap {
                background: #f8f9fa;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
                max-width: 380px;
                margin: 0 auto;
            }
            .team-show-image {
                display: block;
                width: 100%;
                aspect-ratio: 4 / 5;
                object-fit: cover;
                object-position: center 20%;
            }
            .team-show-description {
                white-space: pre-line;
            }
            .team-show-hero {
                background-image: url('/front-end/images/hero_bg.jpg');
            }
        </style>
    @endpush

    <div class="hero-wrap2 team-show-hero" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
                <div class="col-md-8 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
                    <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
                        <span class="mr-2"><a href="{{ route('home') }}">Home</a></span>
                        <span class="mr-2"><a href="{{ route($team->type === 'board' ? 'board-of-directors' : 'our-team') }}">{{ $team->type === 'board' ? 'Board of Directors' : 'Our Team' }}</a></span>
                        <span>{{ $team->name }}</span>
                    </p>
                    <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">{{ $team->name }}</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="team-show-image-wrap">
                        <img
                            src="{{ $team->profile_image ? asset('storage/' . $team->profile_image) : asset('front-end/images/person_1.jpg') }}"
                            alt="{{ $team->name }}"
                            class="team-show-image"
                        >
                    </div>
                </div>
                <div class="col-lg-8">
                    <h2 class="mb-2">{{ $team->name }}</h2>
                    <p class="text-muted mb-3">{{ $team->position }}</p>

                    @if($team->description)
                        <div class="team-show-description mb-4">{{ $team->description }}</div>
                    @endif

                    @if($team->email || $team->instagram || $team->linkedin)
                        <div class="d-flex align-items-center flex-wrap">
                            @if($team->email)
                                <a href="mailto:{{ $team->email }}" class="mr-3 mb-2" title="Email">
                                    <span class="icon-envelope"></span> {{ $team->email }}
                                </a>
                            @endif

                            @if($team->instagram)
                                <a href="{{ str_starts_with($team->instagram, 'http') ? $team->instagram : 'https://instagram.com/' . ltrim($team->instagram, '@') }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mr-3 mb-2"
                                   title="Instagram">
                                    <span class="icon-instagram"></span> Instagram
                                </a>
                            @endif

                            @if($team->linkedin)
                                <a href="{{ str_starts_with($team->linkedin, 'http') ? $team->linkedin : 'https://linkedin.com/in/' . $team->linkedin }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mb-2"
                                   title="LinkedIn">
                                    <span class="icon-linkedin"></span> LinkedIn
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
