<x-landing-layout>
   
    <div class="hero-wrap2" style="background-image: url({{ asset('front-end/images/hero_bg.jpg') }});" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
               <span class="mr-2"><a href="{{ route('home') }}">Home</a></span>
               <span class="mr-2">Join us</span>
               <span class="mr-2"><a href="{{ route('resources.recruit') }}">Recruitment Portal</a></span>
               <span>{{ $job->title }}</span>
             </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">{{ $job->title }}</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section">
      <div class="container">
        
      @if(session('success'))
                <div class="alert alert-success">
                  {{ session('success') }}
                </div>
              @endif

        <div class="row">
          <div class="col-lg-12 ftco-animate mb-5">
            <div class="bg-light p-4" style="border-radius: 10px; border-left: 5px solid #0d78b8;">
              <h3 class="mb-3 text-primary">Job Details</h3>

              <ul class="list-unstyled mb-4">
                @if($job->location)
                  <li class="mb-2"><span class="icon-map-marker text-primary mr-2"></span> <strong>Location:</strong> {{ $job->location }}</li>
                @endif
                @if($job->employment_type)
                  <li class="mb-2"><span class="icon-briefcase text-primary mr-2"></span> <strong>Type:</strong> {{ $job->employment_type }}</li>
                @endif
                @if($job->deadline)
                  <li class="mb-2"><span class="icon-calendar text-primary mr-2"></span> <strong>Deadline:</strong> {{ $job->deadline->format('M d, Y') }}</li>
                @endif
              </ul>

              @if($job->description)
                <div class="text-justify" style="line-height: 1.9;">
                  {!! nl2br(e($job->description)) !!}
                </div>
              @else
                <p class="mb-0">No additional description is available for this role.</p>
              @endif
            </div>
          </div>

          <div class="col-lg-12 ftco-animate">
            <div class="p-4" style="border: 1px solid #e9ecef; border-radius: 10px;">
              <h3 class="mb-4 text-primary">Apply for this Job</h3>

              @if(session('success'))
                <div class="alert alert-success">
                  {{ session('success') }}
                </div>
              @endif

              @if($job->position_filled_at)
                <div class="alert alert-warning mb-0">
                  <strong>This position has been filled.</strong> We are no longer accepting applications for this role.
                  <span class="d-block mt-2 mb-0"><a href="{{ route('resources.recruit') }}" class="text-primary font-weight-bold">Browse other openings</a></span>
                </div>
              @elseif($job->isDeadlinePassed())
                <div class="alert alert-warning mb-0">
                  <strong>The application deadline has passed.</strong> We are no longer accepting applications for this role.
                  <span class="d-block mt-2 mb-0"><a href="{{ route('resources.recruit') }}" class="text-primary font-weight-bold">Browse other openings</a></span>
                </div>
              @else

              <form action="{{ route('resources.recruit.apply', $job->slug) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                  <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror"
                         id="name" name="name" value="{{ old('name') }}" required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror"
                         id="email" name="email" value="{{ old('email') }}" required>
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label for="cover_letter" class="form-label">Application Letter <span class="text-danger">*</span></label>
                  <textarea class="form-control @error('cover_letter') is-invalid @enderror"
                            id="cover_letter" name="cover_letter" rows="6"
                            placeholder="Write your application letter here..." required>{{ old('cover_letter') }}</textarea>
                  @error('cover_letter')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Max 5000 characters.</small>
                </div>

                <div class="mb-3">
                  <label for="cv" class="form-label">CV (PDF) <span class="text-danger">*</span></label>
                  <input type="file" class="form-control @error('cv') is-invalid @enderror"
                         id="cv" name="cv" accept="application/pdf" required>
                  @error('cv')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">PDF only. Max 10MB.</small>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary px-4 py-3">Submit Application</button>
                </div>
              </form>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>

</x-landing-layout>

