<x-landing-layout>

<style>
  .stem-page-section {
    padding: 3em 0;
  }

  .stem-page-section--tight {
    padding: 2.25em 0;
  }

  .stem-page-title {
    font-size: 2.35rem;
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -0.02em;
    color: #222;
    margin-bottom: 0.85rem;
  }

  .stem-page-copy {
    font-size: 1.15rem;
    font-weight: 300;
    line-height: 1.65;
    color: #555;
    margin-bottom: 0;
  }

  .stem-page-media {
    width: 100%;
    min-height: 320px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    border-radius: 8px;
  }

  .stem-page-media--sm {
    min-height: 154px;
  }

  .stem-page-media--md {
    min-height: 320px;
  }

  .stem-page-media--lg {
    min-height: 380px;
  }

  .stem-page-band {
    min-height: 280px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  /* What We Do — compact intro strip */
  .stem-intro {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 2rem;
    align-items: center;
  }

  .stem-intro__media {
    min-height: 300px;
    border-radius: 8px;
    background-size: cover;
    background-position: center;
  }

  .stem-intro__kicker {
    display: inline-block;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0077b6;
    margin-bottom: 0.55rem;
  }

  /* At the Heart — image band + text panel */
  .stem-heart {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    min-height: 340px;
    border-radius: 10px;
    overflow: hidden;
    background: #f4f7fa;
  }

  .stem-heart__media {
    min-height: 280px;
    background-size: cover;
    background-position: center;
  }

  .stem-heart__body {
    padding: 2.25rem 2rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-left: 4px solid #0077b6;
  }

  /* VutaMdogo — text above, collage full width */
  .stem-vuta__header {
    max-width: 640px;
    margin-bottom: 1.5rem;
  }

  .stem-vuta__collage {
    display: grid;
    grid-template-columns: 1.7fr 1fr;
    gap: 0.6rem;
    min-height: 340px;
  }

  .stem-vuta__main {
    min-height: 340px;
    border-radius: 8px;
    background-size: cover;
    background-position: center;
  }

  .stem-vuta__stack {
    display: grid;
    grid-template-rows: 1fr 1fr;
    gap: 0.6rem;
  }

  .stem-vuta__stack > div {
    border-radius: 8px;
    background-size: cover;
    background-position: center;
    min-height: 165px;
  }

  /* Chomoza image placeholders */
  .stem-img-slot {
    min-height: 200px;
    border-radius: 8px;
    background: #eef3f7;
    border: 1px dashed #b7c6d6;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #6b7c8f;
    text-align: center;
    padding: 1rem;
  }

  .stem-img-slot__name {
    font-size: 1.05rem;
    font-weight: 700;
    color: #3d4f63;
    margin-bottom: 0.25rem;
  }

  .stem-img-slot__hint {
    font-size: 0.82rem;
    color: #7a8b9c;
  }

  .stem-img-media {
    min-height: 200px;
    width: 100%;
    border-radius: 8px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  /* Club visits video template */
  .stem-visits-template {
    border: 2px dashed #c5d3e0;
    border-radius: 10px;
    background: #f7fafc;
    padding: 1.75rem;
  }

  .stem-visits-template__label {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #0077b6;
    margin-bottom: 0.85rem;
  }

  .stem-visits-layout {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    gap: 1.75rem;
    align-items: center;
  }

  .stem-video-slot {
    position: relative;
    min-height: 280px;
    border-radius: 10px;
    background-color: #1a2330;
    background-size: cover;
    background-position: right center;
    background-repeat: no-repeat;
    border: 1px dashed #6b7c8f;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .stem-video-slot__play {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
  }

  .stem-video-slot__play::after {
    content: "";
    display: block;
    width: 0;
    height: 0;
    border-top: 12px solid transparent;
    border-bottom: 12px solid transparent;
    border-left: 18px solid #0077b6;
    margin-left: 4px;
  }

  .stem-video-slot__caption {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    padding: 0.75rem 1rem;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.65));
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.85rem;
    text-align: center;
  }

  @media (max-width: 991.98px) {
    .stem-intro,
    .stem-heart,
    .stem-vuta__collage,
    .stem-visits-layout {
      grid-template-columns: 1fr;
    }

    .stem-heart__body {
      border-left: none;
      border-top: 4px solid #0077b6;
      padding: 1.5rem 1.25rem;
    }

    .stem-intro__media,
    .stem-vuta__main {
      min-height: 240px;
    }
  }

  @media (max-width: 767.98px) {
    .stem-page-section {
      padding: 2em 0;
    }

    .stem-page-title {
      font-size: 1.85rem;
    }

    .stem-page-copy {
      font-size: 1.05rem;
    }

    .stem-page-media,
    .stem-page-media--md,
    .stem-page-media--lg {
      min-height: 240px;
    }
  }
</style>

  <div class="hero-wrap2" style="background-image: url('{{ asset('front-end/images/hero_bg.jpg') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>What We Do</span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">In School STEM Clubs</h1>
          </div>
        </div>
      </div>
    </div>

  <!-- What We Do — compact intro -->
  <section class="stem-page-section stem-page-section--tight">
    <div class="container">
      <div class="stem-intro">
        <div>
          <span class="stem-intro__kicker">In School STEM Clubs</span>
          <h2 class="stem-page-title">What We Do</h2>
          <p class="stem-page-copy">
            Empowering children, especially girls from rural areas to thrive in STEM education through our <strong>VUTAMDOGO & CHOMOZA STEM Model</strong> under Agenda 2049.
          </p>
        </div>
        <div class="stem-intro__media"
             style="background-image: url({{ asset('front-end/images/stem-club.jpg') }});"></div>
      </div>
    </div>
  </section>

  <!-- At the Heart — panel layout -->
  <section class="stem-page-section stem-page-section--tight">
    <div class="container">
      <div class="stem-heart">
        <div class="stem-heart__media"
             style="background-image: url({{ asset('front-end/images/heart.jpg') }});"></div>
        <div class="stem-heart__body">
          <h2 class="stem-page-title">At the Heart</h2>
          <p class="stem-page-copy">
            At the heart of Adilisha's work are the <strong>VutaMdogo</strong> and <strong>Chomoza STEM Models</strong>, designed to support children especially girls from rural areas to excel in STEM education.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- VutaMdogo — text first, collage below -->
  <section id="vutamdogo" class="stem-page-section bg-light" style="scroll-margin-top: 90px;">
    <div class="container">
      <div class="stem-vuta__header">
        <span class="stem-intro__kicker">Primary STEM Model</span>
        <h2 class="stem-page-title">VutaMdogo</h2>
        <p class="stem-page-copy">
          VutaMdogo focuses on foundational STEM learning for primary school children by integrating the fundamental <strong>3R skills</strong>, Reading, Writing, and Arithmetic into fun, interactive STEM club activities. It helps build confidence and curiosity in young learners from an early age.
        </p>
      </div>
      <div class="stem-vuta__collage">
        <div class="stem-vuta__main"
             style="background-image: url({{ asset('front-end/images/vutamdogo.jpg') }});"></div>
        <div class="stem-vuta__stack">
          <div style="background-image: url({{ asset('front-end/images/vutamdogo2.jpg') }});"></div>
          <div style="background-image: url({{ asset('front-end/images/vutamdogo3.jpg') }});"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Chomoza STEM Project -->
  <section id="chomoza" class="stem-page-section" style="scroll-margin-top: 90px;">
    <div class="container">
      <div class="row align-items-start mb-4">
        <div class="col-lg-5 mb-4 mb-lg-0 pr-lg-4">
          <span class="stem-intro__kicker">Secondary STEM Model</span>
          <h2 class="stem-page-title">Chomoza STEM Project</h2>
          <p class="stem-page-copy">
            Chomoza targets secondary school girls through project-based learning, mentorship, and real-world STEM exposure. Girls participate in hands-on STEM projects, receive guidance from professionals, and gain practical experience through job shadowing and internships building confidence and skills for future STEM careers.
          </p>
        </div>
        <div class="col-lg-7">
          <div class="stem-page-media stem-page-media--lg"
               style="background-image: url({{ asset('front-end/images/chomoza-club.jpg') }});"></div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-4 mb-3 mb-md-0">
          <div class="stem-img-media"
               style="background-image: url('{{ asset('front-end/images/chomoza-1.jpg') }}');"
               role="img" aria-label="Chomoza STEM Club activity 1"></div>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
          <div class="stem-img-media"
               style="background-image: url('{{ asset('front-end/images/chomoza-2.jpg') }}');"
               role="img" aria-label="Chomoza STEM Club activity 2"></div>
        </div>
        <div class="col-md-4">
          <div class="stem-img-media"
               style="background-image: url('{{ asset('front-end/images/chomoza-3.jpg') }}');"
               role="img" aria-label="Chomoza STEM Club activity 3"></div>
        </div>
      </div>
      <div class="row mt-3">
        <div class="col-md-4 mb-3 mb-md-0">
          <div class="stem-img-media"
               style="background-image: url('{{ asset('front-end/images/chomoza-4.jpg') }}');"
               role="img" aria-label="Chomoza STEM Club activity 4"></div>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
          <div class="stem-img-media"
               style="background-image: url('{{ asset('front-end/images/chomoza-5.jpg') }}');"
               role="img" aria-label="Chomoza STEM Club activity 5"></div>
        </div>
        <div class="col-md-4">
          <div class="stem-img-media"
               style="background-image: url('{{ asset('front-end/images/chomoza-6.jpg') }}');"
               role="img" aria-label="Chomoza STEM Club activity 6"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Club visits video section -->
  <section class="stem-page-section stem-page-section--tight bg-light">
    <div class="container">
      <div class="stem-visits-template">
        <span class="stem-visits-template__label">STEM Club Visits</span>
        <div class="stem-visits-layout">
          <div class="stem-video-slot"
               style="background-image: url('{{ asset('front-end/images/club-visits.jpg') }}');"
               role="img"
               aria-label="A group of attentive school students sitting together during a STEM club visit">
            {{-- Replace this slot with a click-to-play video later --}}
            <div class="stem-video-slot__play" aria-hidden="true"></div>
            <div class="stem-video-slot__caption">
              Highlights from our STEM club visits across partner schools
            </div>
          </div>
          <div>
            <h2 class="stem-page-title">Club Visits</h2>
            <p class="stem-page-copy mb-0">
              Through regular visits to our partner schools, our team works directly with students and teachers to guide hands-on experiments, robotics builds, and collaborative problem-solving sessions—bringing STEM learning to life in every club.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

</x-landing-layout>
