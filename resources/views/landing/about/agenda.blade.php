<x-landing-layout>

    <div class="hero-wrap2" style="background-image: url({{ asset('front-end/images/hero_bg.jpg') }});" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
                <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
                    <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>Who We Are</span> </p>
                    <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Adilisha Agenda 2049</h1>
               </div>
            </div>
        </div>
    </div>

    <section class="ftco-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 ftco-animate text-center">
                    <h2 class="mb-4">STEM Clubs and Labs in Every Tanzanian School</h2>
                </div>
            </div>

            <div class="row d-flex align-items-center">
                <!-- Image -->
                <div class="col-md-6 ftco-animate">
                    <div class="img img-about align-self-stretch rounded"
                        style="background-image: url({{ asset('front-end/images/agenda3.jpg') }}); width: 100%; height: 100%; min-height: 420px;">
                    </div>
                </div>

                <!-- Vision and Goal Content -->
                <div class="col-md-6 pl-md-5 ftco-animate">
                    <h1 class="mb-3 text-dark" >Vision and Goal</h1>
                    <p class="lead text-justify">
                        Empowering young Tanzanians especially girls by expanding STEM access. By 2049, our goal is STEM clubs and labs in all 3,904 government secondary schools, shaping the future workforce and tackling poverty, gender inequality, and tech advancement.
                    </p>
                    
                    <p class="font-weight-bold text-primary text-justify"  style="font-size: 1.4rem; font-weight: 300; line-height: 1.6;">
                        Equip all government secondary schools with fully functioning STEM clubs by 2030 and STEM labs by 2049.
                    </p>


                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section bg-primary">
        <div class="container">
            <div class="row d-flex align-items-center">
                <!-- Why STEM Content -->
                <div class="col-md-8 pr-md-5 ftco-animate">
                    <h2 class="mb-4 text-white font-weight-bold">Why STEM? The Case for Action in Tanzania</h2>

                    <p class="text-white text-justify" style="font-size: 1.25rem;">
                        There is a significant gender gap in STEM fields in Tanzania, with only 25% of students pursuing these subjects being girls. Rural schools face additional challenges as they often lack adequate resources for science and technology education, which only further widens educational inequality. As Tanzania works to strengthen its position in the digital economy and the global marketplace, the country urgently needs a STEM-literate workforce to ensure its youth are equipped for future opportunities.
                    </p>
                </div>

                <!-- Image -->
                <div class="col-md-4 ftco-animate">
                    <div class="img img-about align-self-stretch rounded"
                        style="background-image: url({{ asset('front-end/images/agenda-stats.png') }}); width: 100%; height: 100%; min-height: 420px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-md-10 ftco-animate">

                    <div class="bg-light p-5" style="border-radius: 10px; border-left: 5px solid #0d78b8;">

                        <h3 class="mb-4 text-primary">
                            Our Approach
                        </h3>

                        <p class="text-justify" style="font-size: 1.25rem;">
                            Building STEM clubs and labs will foster problem solving skills, creativity, and innovation in students, giving them the tools to contribute to national development and global challenges.

                        </p>
                        <p class="text-justify" style="font-size: 1.25rem;">
                            Investment in STEM education will uplift entire communities by preparing youth for careers in high-demand fields.
                        </p>

                    </div>

                </div>
            </div>

        </div>
    </section>



    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 ftco-animate">

                    <h2 class="mb-4 text-center">Measurable Impact and Outcomes</h2>

                    <div class="row mt-5">
                        <!-- By 2030 -->
                        <div class="col-md-6 mb-4">
                            <div class="services p-4 h-100 bg-white shadow-sm rounded">
                                <h3 class="mb-3 text-primary">By 2030 (STEM Clubs)</h3>
                                <ul class="list-unstyled text-justify" style="font-size: 1.25rem;">
                                    <li class="mb-2"><strong>3 million students</strong> (50% girls) engaged in STEM learning.</li>
                                    <li class="mb-2"><strong>100,000 students</strong> prepared to pursue higher education and careers in STEM fields.</li>
                                    <li class="mb-2">Reduction in dropout rates for girls due to increased engagement and leadership opportunities.</li>
                                </ul>
                            </div>
                        </div>

                        <!-- By 2049 -->
                        <div class="col-md-6 mb-4">
                            <div class="services p-4 h-100 bg-white shadow-sm rounded">
                                <h3 class="mb-3 text-primary">By 2049 (STEM Labs)</h3>
                                <ul class="list-unstyled text-justify" style="font-size: 1.25rem;">
                                    <li class="mb-2">Fully equipped labs in <strong>3,904 schools</strong>.</li>
                                    <li class="mb-2">Tanzania positioned as a <strong>STEM innovation hub</strong> in East Africa.</li>
                                    <li class="mb-2"><strong>5 million graduates</strong> equipped with skills for the digital economy and STEM careers.</li>
                                </ul>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

   
    <section class="ftco-section pt-0 mt-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12 ftco-animate text-center">
                    <h2 class="mb-3">Read the Full Agenda</h2>
                
                </div>
            </div>

            <div class="row">
                <div class="col-12 ftco-animate">
                    <div id="agenda-flipbook"
                         class="agenda-flipbook"
                         tabindex="0"
                         role="region"
                         aria-label="Adilisha Agenda 2049 interactive document"
                         data-pdf-url="{{ route('agenda-2049.document') }}"
                         data-download-url="{{ route('agenda-2049.document') }}"
                         data-worker-url="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js">

                        {{-- Stage: the book only (controls/thumbnails intentionally hidden) --}}
                        <div class="agenda-flipbook__stage" style="display:none;">
                            <div class="agenda-flipbook__book-area">
                                <div class="agenda-flipbook__zoom">
                                    <div id="agenda-book"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Loading / fallback --}}
                        <div class="agenda-flipbook__status" role="status" aria-live="polite">
                            <div class="spinner" aria-hidden="true"></div>
                            <p class="agenda-flipbook__progress">Loading document…</p>
                        </div>
                    </div>

               
                </div>
            </div>
        </div>
    </section>

    @push('head')
        <link rel="stylesheet" href="{{ asset('front-end/css/agenda-flipbook.css') }}">
    @endpush

    @push('scripts')
        {{-- PDF rendering engine (renders pages to canvas on demand) --}}
        <script defer src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
        {{-- Realistic page-turn engine --}}
        <script defer src="https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.js"></script>
        {{-- Viewer logic (must load after the two libraries above) --}}
        <script defer src="{{ asset('front-end/js/agenda-flipbook.js') }}"></script>
    @endpush

</x-landing-layout>