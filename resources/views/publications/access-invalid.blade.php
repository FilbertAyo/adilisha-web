<x-landing-layout>
    <div class="hero-wrap2" style="background-image: url('{{ asset('front-end/images/hero_bg.jpg') }}');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
                <div class="col-md-8 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
                    <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Access Unavailable</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="alert alert-warning text-center p-5">
                        <i class="icon-lock" style="font-size: 48px; display: block; margin-bottom: 16px;"></i>
                        <h4 class="mb-3">This access link is no longer valid</h4>
                        <p class="mb-4">{{ $reason }}</p>
                        <p class="text-muted small mb-4">
                            Secure links expire after approval. If you need access again, please submit a new request from our publications page.
                        </p>
                        <a href="{{ route('resources.reports') }}" class="btn btn-primary">Browse Publications</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
