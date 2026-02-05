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
            <span>Mentorship & Coaching</span>
          </p>
          <h1 class="mb-4 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }" style="font-size: 4.5rem; font-weight: 700; letter-spacing: -0.02em;">Mentorship, Coaching, and Role-Model Engagement</h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Overview Section -->
  <section class="ftco-section py-5" style="padding-top: 100px !important; padding-bottom: 100px !important;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="img img-about align-self-stretch rounded shadow-lg"
               style="background-image: url({{ asset('front-end/images/area5.jpg') }}); width: 100%; height: 100%; min-height: 500px; background-size: cover; background-position: center;">
          </div>
        </div>
        <div class="col-lg-6 pl-lg-5">
          <h2 class="mb-4" style="font-size: 3.5rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.02em;">What We Do</h2>
          <p class="mb-4" style="font-size: 1.4rem; font-weight: 300; line-height: 1.6;">
            Mentorship and role-model engagement play a central role in shaping students' confidence, aspirations, and leadership skills.
          </p>
        </div>
      </div>
    </div>
  </section>



  <!-- How We Engage Section -->
  <section class="ftco-section bg-primary py-5" style="padding-top: 100px !important; padding-bottom: 100px !important;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 order-lg-2">
          <div class="img img-about align-self-stretch"
               style="background-image: url({{ asset('front-end/images/mentorship.png') }}); width: 100%; height: 100%; min-height: 500px; background-size: cover; background-position: center;">
          </div>
        </div>
        <div class="col-lg-6 pr-lg-5 order-lg-1">
          <h2 class="mb-4 text-white" style="font-size: 3.5rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.02em;">How We Engage</h2>
          <p class="text-white mb-4" style="font-size: 1.4rem; font-weight: 300; line-height: 1.6;">
            Through structured mentorship programs, career talks, school visits, and digital engagement platforms, students interact with professionals, innovators, and STEM practitioners who provide guidance, inspiration, and exposure to real-world career pathways.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Impact Section -->
  <section class="ftco-section bg-light py-5" style="padding-top: 100px !important; padding-bottom: 100px !important;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="img img-about align-self-stretch"
               style="background-image: url({{ asset('front-end/images/grow.png') }}); width: 100%; height: 100%; min-height: 500px; background-size: cover; background-position: center;">
          </div>
        </div>
        <div class="col-lg-6 pl-lg-5">
          <h2 class="mb-4" style="font-size: 3.5rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.02em; color: #333;">Impact</h2>
          <p class="mb-4" style="font-size: 1.4rem; font-weight: 300; line-height: 1.6; color: #666;">
            This component addresses social and cultural barriers, supports personal development, and encourages girls to envision and pursue futures in science and technology.
          </p>
        </div>
      </div>
    </div>
  </section>

</x-landing-layout>
