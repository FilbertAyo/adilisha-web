<x-landing-layout>
   
    <div class="hero-wrap2" style="background-image: url({{ asset('front-end/images/hero_bg.jpg') }});" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>Join us</span> <span>Recruitment Portal</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Recruitment Portal</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section">
      <div class="container">
        @if($jobs->isEmpty())
          <div class="row justify-content-center">
            <div class="col-md-10 ftco-animate">
              <div class="text-center py-5">
                <div class="mb-5">
                  <span class="icon-times-circle text-warning" style="font-size: 120px; display: block; margin-bottom: 30px;"></span>
                  <h2 class="mb-4 text-primary">Portal Currently Closed</h2>
                  <p class="lead mb-4" style="font-size: 20px;" class="text-justify">
                    We appreciate your interest in joining the Adilisha team.
                    Unfortunately, we are not accepting applications at this time.
                  </p>
                </div>

                <div class="bg-light p-5 mb-5" style="border-radius: 10px; border-left: 5px solid #0d78b8;">
                  <h3 class="mb-4 text-primary">No Opportunities Available</h3>
                  <p style="line-height: 1.8;" class="text-justify">
                    We are currently not recruiting for any open positions. Please check back later for future opportunities,
                    or feel free to explore our <a href="{{ route('resources.carrier') }}" class="text-primary font-weight-bold">Career Opportunities</a> page to learn more about
                    the types of roles we typically offer and our organization's values and policies.
                  </p>
                </div>
              </div>
            </div>
          </div>
        @else
          <div class="row  pb-3">
            <div class="col-md-12 heading-section ftco-animate">
              <h2>Open Positions</h2>
              <p class="mt-3">Select a position below to view details and submit your application.</p>
            </div>
          </div>

          <div class="row">
            @foreach($jobs as $job)
              <div class="col-12 mb-3 ftco-animate" >
                <div class="d-flex align-items-center justify-content-between p-4 bg-light" style="border-radius: 10px; border-left: 5px solid #0d78b8;">
                  <div class="pr-3">
                    <h3 class="heading mb-2">{{ $job->title }}</h3>
                    <ul class="list-unstyled mb-0">
                      @if($job->location)
                        <li class="mb-1"><span class="icon-map-marker text-primary mr-2"></span> {{ $job->location }}</li>
                      @endif
                      @if($job->employment_type)
                        <li class="mb-1"><span class="icon-briefcase text-primary mr-2"></span> {{ $job->employment_type }}</li>
                      @endif
                      @if($job->deadline)
                        <li class="mb-1"><span class="icon-calendar text-primary mr-2"></span> Deadline: {{ $job->deadline->format('M d, Y') }}</li>
                      @endif
                    </ul>
                  </div>
                  <div class="text-right">
                    <a href="{{ route('resources.recruit.show', $job->slug) }}" class="btn btn-primary py-2 px-4">
                      View & Apply
                    </a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>

    

</x-landing-layout>

