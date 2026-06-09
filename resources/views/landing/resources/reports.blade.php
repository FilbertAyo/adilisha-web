<x-landing-layout>

  <div class="hero-wrap2" style="background-image: url('{{ asset('front-end/images/hero_bg.jpg') }}');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
      <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
        <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
          <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
            <span class="mr-2"><a href="{{ route('home') }}">Home</a></span>
            <span class="mr-2"><a href="#">Resources</a></span>
          </p>
          <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Publications</h1>
          <p class="text-white-50">Browse our document library. Request access to view and download publications.</p>
        </div>
      </div>
    </div>
  </div>

  <section class="ftco-section pt-0">
    <div class="container">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
          <i class="icon-check-circle mr-2"></i>{{ session('success') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
          <i class="icon-warning mr-2"></i>{{ session('error') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      @endif


      @if($reports->count() > 0)
        <div class="row mt-5">
          @foreach($reports as $report)
            <div class="col-md-6 col-lg-4 ftco-animate mb-4">
              <div class="card border-0 shadow-sm h-100 publication-card">
                @if($report->thumbnail_path)
                  <div style="height: 220px; overflow: hidden; border-radius: 8px 8px 0 0;">
                    <img src="{{ $report->thumbnail_url }}"
                         alt="{{ $report->title }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                  </div>
                @else
                  <div class="bg-primary" style="height: 220px; border-radius: 8px 8px 0 0; display: flex; align-items: center; justify-content: center;">
                    <i class="icon-file-text text-white" style="font-size: 64px; opacity: 0.8;"></i>
                  </div>
                @endif

                <div class="card-body d-flex flex-column">
                  <div class="mb-2">
                    <span class="badge badge-info" style="font-size: 11px;">{{ $report->category_label }}</span>
                    @if($report->year)
                      <span class="badge badge-secondary ml-1" style="font-size: 11px;">{{ $report->year }}</span>
                    @endif
                    @if($report->is_featured)
                      <span class="badge badge-warning ml-1" style="font-size: 10px;">Featured</span>
                    @endif
                  </div>

                  <h5 class="mb-2">{{ $report->title }}</h5>

                  <small class="text-muted d-block mb-2">
                    {{ $report->published_date ? $report->published_date->format('F Y') : 'N/A' }}
                  </small>

                  @if($report->description)
                    <p class="text-muted small mb-3 flex-grow-1">
                      {{ Str::limit($report->description, 120) }}
                    </p>
                  @endif

                  <div class="mt-auto">
                    @if($report->isOpen())
                      <a href="{{ route('publications.download', $report->id) }}"
                         class="btn btn-success btn-sm btn-block">
                        <i class="icon-download mr-2"></i>Download
                      </a>
                    @else
                      <button type="button"
                              class="btn btn-primary btn-sm btn-block request-access-btn"
                              data-toggle="modal"
                              data-target="#requestAccessModal"
                              data-report-id="{{ $report->id }}"
                              data-report-title="{{ $report->title }}">
                        <i class="icon-lock mr-2"></i>Express Interest
                      </button>
                 
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        @if($reports->hasPages())
          <div class="row mt-5">
            <div class="col text-center">
              <div class="block-27">
                {{ $reports->links() }}
              </div>
            </div>
          </div>
        @endif
      @else
        <div class="row mt-3">
          <div class="col-md-12 text-center">
            <div class="alert alert-info">
              <i class="icon-info-circle mr-2"></i>
              @if(request()->hasAny(['search', 'category', 'year']))
                No publications found matching your criteria. <a href="{{ route('resources.reports') }}">Clear filters</a>
              @else
                No publications available at this time. Please check back later.
              @endif
            </div>
          </div>
        </div>
      @endif
    </div>
  </section>

  <div class="modal fade" id="requestAccessModal" tabindex="-1" role="dialog" aria-labelledby="requestAccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <form id="requestAccessForm" method="POST" action="">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="requestAccessModalLabel">Request Access</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <p class="text-muted mb-4">You are requesting access to: <strong id="modalPublicationTitle"></strong></p>

            <div class="row">
              <div class="col-md-6 form-group">
                <label for="full_name">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
              </div>
              <div class="col-md-6 form-group">
                <label for="email">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
              </div>
              <div class="col-md-6 form-group">
                <label for="phone">Phone <small class="text-muted">(optional)</small></label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
              </div>
              <div class="col-md-6 form-group">
                <label for="country">Country <span class="text-danger">*</span></label>
                <select class="form-control" id="country" name="country" required>
                  <option value="">Select country...</option>
                  @foreach(config('countries') as $country)
                    <option value="{{ $country }}" {{ old('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-12 form-group mb-0">
                <label for="message">Message <span class="text-danger">*</span></label>
                <textarea class="form-control" id="message" name="message" rows="3" required>{{ old('message') }}</textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Submit Request</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var modal = document.getElementById('requestAccessModal');
      var form = document.getElementById('requestAccessForm');
      var titleEl = document.getElementById('modalPublicationTitle');

      document.querySelectorAll('.request-access-btn').forEach(function (button) {
        button.addEventListener('click', function () {
          var reportId = this.getAttribute('data-report-id');
          var reportTitle = this.getAttribute('data-report-title');
          form.action = '{{ url('/publications') }}/' + reportId + '/request-access';
          titleEl.textContent = reportTitle;
        });
      });

      @if($errors->any() && old('full_name'))
        $('#requestAccessModal').modal('show');
      @endif
    });
  </script>
  @endpush

</x-landing-layout>
