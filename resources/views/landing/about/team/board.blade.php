<x-landing-layout>
    @push('head')
        @if($boards->isNotEmpty() && $boards->take(3)->filter(fn($b) => $b->profile_image)->isNotEmpty())
            @foreach($boards->take(3) as $board)
                @if($board->profile_image)
                    <link rel="preload" as="image" href="{{ asset('storage/' . $board->profile_image) }}">
                @endif
            @endforeach
        @endif
        <style>
          .team-card-clickable {
            cursor: pointer;
            border: 1px solid #e2e8f0;
            box-shadow: none;
            transition: transform 0.2s ease, border-color 0.2s ease;
            height: 100%;
          }
          .team-card-clickable:hover,
          .team-card-clickable:focus {
            transform: translateY(-4px);
            border-color: #126cbf;
            box-shadow: none;
          }
          .team-description-preview {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            white-space: pre-line;
            text-overflow: ellipsis;
            min-height: 4.5em;
          }
        </style>
    @endpush

    <div class="hero-wrap2" style="background-image: url('front-end/images/hero_bg.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>Who We Are</span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Board of Directors</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section bg-light">
      <div class="container">
       
        <div class="row">
          @forelse($boards as $board)
            <div class="col-lg-4 col-md-6 d-flex mb-4 ftco-animate">
              <div
                class="staff w-100 team-card-clickable js-team-card"
                role="button"
                tabindex="0"
                data-url="{{ route('our-team.show', $board) }}"
              >
                <div class="img mb-4" style="position: relative; overflow: hidden; aspect-ratio: 1/1; background-color: #f8f9fa;">
                  <img 
                    src="{{ $board->profile_image ? asset('storage/' . $board->profile_image) : asset('front-end/images/person_1.jpg') }}" 
                    alt="{{ $board->name }}"
                    loading="lazy"
                    data-fallback="{{ asset('front-end/images/person_1.jpg') }}"
                    class="team-profile-img"
                    style="width: 100%; height: 100%; object-fit: cover; object-position: center 20%; opacity: 0;"
                  >
                </div>
                <div class="info text-center">
                  <h3><a href="#">{{ $board->name }}</a></h3>
                  <span class="position">{{ $board->position }}</span>
                  @if($board->description)
                    <div class="text mt-3">
                      <p class="team-description-preview">{{ $board->description }}</p>
                    </div>
                  @endif
                  @if($board->instagram || $board->linkedin || $board->email)
                    <div class="mt-3">
                      @if($board->email)
                        <a href="mailto:{{ $board->email }}" class="mx-2 js-card-action" title="Email"><span class="icon-envelope"></span></a>
                      @endif
                      @if($board->instagram)
                        <a href="{{ str_starts_with($board->instagram, 'http') ? $board->instagram : 'https://instagram.com/' . ltrim($board->instagram, '@') }}" target="_blank" class="mx-2 js-card-action" title="Instagram"><span class="icon-instagram"></span></a>
                      @endif
                      @if($board->linkedin)
                        <a href="{{ str_starts_with($board->linkedin, 'http') ? $board->linkedin : 'https://linkedin.com/in/' . $board->linkedin }}" target="_blank" class="mx-2 js-card-action" title="LinkedIn"><span class="icon-linkedin"></span></a>
                      @endif
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @empty
            <div class="col-12 text-center">
              <p class="text-muted">Board of Directors information coming soon.</p>
            </div>
          @endforelse
        </div>
      </div>
    </section>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const cards = document.querySelectorAll('.js-team-card');

        cards.forEach((card) => {
          card.addEventListener('click', function (event) {
            if (event.target.closest('.js-card-action')) {
              return;
            }
            if (card.dataset.url) {
              window.location.href = card.dataset.url;
            }
          });

          card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
              event.preventDefault();
              if (card.dataset.url) {
                window.location.href = card.dataset.url;
              }
            }
          });
        });
      });
    </script>

</x-landing-layout>
