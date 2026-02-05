<x-landing-layout>

  <!-- Hero Section -->
  <div class="hero-wrap2" style="background-image: url('{{ asset('front-end/images/hero_bg.jpg') }}');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
      <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
        <div class="col-md-10 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
          <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
            <span class="mr-2"><a href="{{ route('home') }}">Home</a></span>
            <span class="mr-2"><a href="#">Programs</a></span>
            <span>STEM Labs</span>
          </p>
          <h1 class="mb-4 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }" style="font-size: 4.5rem; font-weight: 700; letter-spacing: -0.02em;">STEM Labs</h1>

        </div>
      </div>
    </div>
  </div>

  <!-- Overview Section -->
  <section class="ftco-section py-5" style="padding-top: 100px !important; padding-bottom: 100px !important;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="img img-about align-self-stretch"
               style="background-image: url({{ asset('front-end/images/agenda2.jpg') }}); width: 100%; height: 100%; min-height: 500px; background-size: cover; background-position: center;">
          </div>
        </div>
        <div class="col-lg-6 pl-lg-5">
          <h2 class="mb-4" style="font-size: 3.5rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.02em;">What We Do</h2>
          <p class="mb-4 text-justify" style="font-size: 1.4rem; font-weight: 300; line-height: 1.6;">
            STEM Labs provide the infrastructure necessary for advanced, practical STEM education. Adilisha implements a <strong>three-tier model</strong> consisting of Physical STEM Labs, Mobile STEM Labs, and Virtual STEM Labs to ensure equitable access across diverse geographic and socioeconomic contexts.
          </p>
        </div>
      </div>
    </div>
  </section>


  <!-- Physical STEM Labs Section -->
  <section class="ftco-section bg-primary py-5" style="padding-top: 100px !important; padding-bottom: 100px !important;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 order-lg-2">
          <div class="img img-about align-self-stretch"
               style="background-image: url({{ asset('front-end/images/physical-stem-labs.png') }}); width: 100%; height: 100%; min-height: 500px; background-size: cover; background-position: center;">
          </div>
        </div>
        <div class="col-lg-6 pr-lg-5 order-lg-1">
          <h2 class="mb-4 text-white" style="font-size: 3.5rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.02em;">Physical STEM Labs</h2>
          <p class="text-white mb-4 text-justify" style="font-size: 1.4rem; font-weight: 300; line-height: 1.6;">
            Physical STEM Labs offer fully equipped environments within schools to support hands-on learning in <strong>electronics, robotics, coding, engineering, and applied sciences</strong>. These permanent facilities provide students with access to professional-grade equipment and tools for practical experimentation and innovation.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Mobile STEM Labs Section -->
  <section class="ftco-section bg-primary py-5" style="padding-top: 100px !important; padding-bottom: 100px !important;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="img img-about align-self-stretch"
               style="background-image: url({{ asset('front-end/images/mobile-stem-labs.png') }}); width: 100%; height: 100%; min-height: 500px; background-size: cover; background-position: center;">
          </div>
        </div>
        <div class="col-lg-6 pl-lg-5">
          <h2 class="mb-4 text-white" style="font-size: 3.5rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.02em; color: #333;">Mobile STEM Labs</h2>
          <p class="text-white mb-4 text-justify" style="font-size: 1.4rem; font-weight: 300; line-height: 1.6; color: #666;">
            Mobile STEM Labs extend these opportunities to <strong>rural and underserved schools</strong> through portable equipment and facilitated learning sessions. This innovative approach brings hands-on STEM education directly to communities that lack permanent lab facilities, ensuring no student is left behind.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Virtual STEM Labs Section -->
  <section class="ftco-section bg-primary py-5" style="padding-top: 100px !important; padding-bottom: 100px !important;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 order-lg-2">
          <div class="img img-about align-self-stretch"
               style="background-image: url({{ asset('front-end/images/virtual-stem-labs.png') }}); width: 100%; height: 100%; min-height: 500px; background-size: cover; background-position: center;">
          </div>
        </div>
        <div class="col-lg-6 pr-lg-5 order-lg-1">
          <h2 class="mb-4 text-white" style="font-size: 3.5rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.02em;">Virtual STEM Labs</h2>
          <p class="text-white mb-4 text-justify" style="font-size: 1.4rem; font-weight: 300; line-height: 1.6;">
            Virtual STEM Labs leverage <strong>digital platforms, simulations, and online content</strong> to enable continuous, scalable, and cost-effective learning beyond physical limitations. This approach ensures national reach and flexibility, allowing students to access quality STEM education anytime, anywhere.
          </p>
          <div class="mt-4">
            <a href="https://adilishastemlabs.com" target="_blank" rel="noopener noreferrer" class="btn btn-light btn-lg px-5 py-3" style="font-size: 1.2rem; font-weight: 600;">
              Visit Our Platform <span class="oi oi-arrow-right ml-2"></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>



</x-landing-layout>
