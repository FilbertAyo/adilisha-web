<x-landing-layout>

<style>
  .fellowship-section {
    padding: 4.5rem 0;
  }

  .fellowship-kicker {
    display: inline-block;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0077b6;
    margin-bottom: 0.55rem;
  }

  .fellowship-title {
    font-size: clamp(1.85rem, 4vw, 2.6rem);
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -0.02em;
    color: #222;
    margin-bottom: 0.75rem;
  }

  .fellowship-copy {
    font-size: 1.15rem;
    font-weight: 300;
    line-height: 1.65;
    color: #555;
    margin-bottom: 0;
  }

  .fellowship-card {
    height: 100%;
    padding: 2rem 1.75rem;
    border-radius: 12px;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .fellowship-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
  }

  .fellowship-card--soft {
    background: #f4f7fa;
  }

  .fellowship-card--primary {
    background: #0077b6;
    color: #fff;
  }

  .fellowship-card--primary .fellowship-title,
  .fellowship-card--primary .fellowship-copy {
    color: #fff;
  }

  .fellowship-learn-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.25rem;
  }

  .fellowship-learn-item {
    background: #fff;
    border: 1px solid rgba(0, 119, 182, 0.12);
    border-radius: 12px;
    padding: 1.5rem 1.35rem;
    height: 100%;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .fellowship-learn-item:hover {
    border-color: rgba(0, 119, 182, 0.35);
    box-shadow: 0 10px 24px rgba(0, 119, 182, 0.08);
  }

  .fellowship-learn-item h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #222;
    margin-bottom: 0.45rem;
  }

  .fellowship-learn-item p {
    font-size: 1rem;
    font-weight: 300;
    line-height: 1.55;
    color: #666;
    margin-bottom: 0;
  }

  .fellowship-learn-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    background: rgba(0, 119, 182, 0.1);
    color: #0077b6;
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 0.85rem;
  }

  /* Vertical journey timeline */
  .fellowship-timeline {
    position: relative;
    max-width: 820px;
    margin: 2.5rem auto 0;
    padding-left: 0;
    list-style: none;
  }

  .fellowship-timeline::before {
    content: "";
    position: absolute;
    left: 1.15rem;
    top: 0.5rem;
    bottom: 0.5rem;
    width: 3px;
    background: linear-gradient(180deg, #0077b6 0%, #48cae4 55%, #023e8a 100%);
    border-radius: 999px;
  }

  .fellowship-phase {
    position: relative;
    padding: 0 0 1.75rem 3.5rem;
  }

  .fellowship-phase:last-child {
    padding-bottom: 0;
  }

  .fellowship-phase__marker {
    position: absolute;
    left: 0;
    top: 0.15rem;
    width: 2.35rem;
    height: 2.35rem;
    border-radius: 50%;
    background: #fff;
    border: 3px solid #0077b6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 700;
    color: #0077b6;
    z-index: 1;
    box-shadow: 0 0 0 4px rgba(0, 119, 182, 0.12);
  }

  .fellowship-phase:nth-child(2) .fellowship-phase__marker { border-color: #0096c7; color: #0096c7; box-shadow: 0 0 0 4px rgba(0, 150, 199, 0.12); }
  .fellowship-phase:nth-child(3) .fellowship-phase__marker { border-color: #00a8e0; color: #00a8e0; box-shadow: 0 0 0 4px rgba(0, 168, 224, 0.12); }
  .fellowship-phase:nth-child(4) .fellowship-phase__marker { border-color: #48cae4; color: #0a6b7c; box-shadow: 0 0 0 4px rgba(72, 202, 228, 0.18); }
  .fellowship-phase:nth-child(5) .fellowship-phase__marker { border-color: #90e0ef; color: #0a6b7c; box-shadow: 0 0 0 4px rgba(144, 224, 239, 0.25); }
  .fellowship-phase:nth-child(6) .fellowship-phase__marker { border-color: #023e8a; color: #023e8a; background: #023e8a; color: #fff; box-shadow: 0 0 0 4px rgba(2, 62, 138, 0.15); }

  .fellowship-phase__card {
    background: #fff;
    border: 1px solid rgba(0, 0, 0, 0.06);
    border-radius: 12px;
    padding: 1.25rem 1.4rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .fellowship-phase__card:hover {
    transform: translateX(4px);
    box-shadow: 0 10px 24px rgba(0, 119, 182, 0.1);
  }

  .fellowship-phase__meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem 0.85rem;
    margin-bottom: 0.35rem;
  }

  .fellowship-phase__range {
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #0077b6;
  }

  .fellowship-phase__badge {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    background: rgba(0, 119, 182, 0.1);
    color: #0077b6;
  }

  .fellowship-phase__card h4 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #222;
    margin-bottom: 0.35rem;
  }

  .fellowship-phase__card p {
    font-size: 1rem;
    font-weight: 300;
    line-height: 1.55;
    color: #666;
    margin-bottom: 0;
  }

  .fellowship-journey-band {
    background: linear-gradient(180deg, #f7fbfe 0%, #ffffff 100%);
  }

  @media (max-width: 991.98px) {
    .fellowship-learn-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 767.98px) {
    .fellowship-section {
      padding: 3.25rem 0;
    }

    .fellowship-learn-grid {
      grid-template-columns: 1fr;
    }

    .fellowship-timeline::before {
      left: 0.95rem;
    }

    .fellowship-phase {
      padding-left: 3rem;
      padding-bottom: 1.35rem;
    }

    .fellowship-phase__marker {
      width: 2rem;
      height: 2rem;
      font-size: 0.72rem;
    }

    .fellowship-phase__card:hover {
      transform: none;
    }
  }

</style>

  <div class="hero-wrap2" style="background-image: url('{{ asset('front-end/images/hero_bg.jpg') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>What We Do</span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">STEM Fellowship</h1>
          </div>
        </div>
      </div>
    </div>

  <!-- Overview & Purpose -->
  <section class="fellowship-section">
    <div class="container">
      <div class="row">
        <div class="col-md-6 mb-4 mb-md-0">
          <div class="fellowship-card fellowship-card--soft">
            <span class="fellowship-kicker">Overview</span>
            <h2 class="fellowship-title">What We Do</h2>
            <p class="fellowship-copy">
              A 12-month programme that equips young women with practical STEM, digital, and workplace skills for employment and entrepreneurship.
            </p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="fellowship-card fellowship-card--primary">
            <span class="fellowship-kicker" style="color: rgba(255,255,255,0.85);">Mission</span>
            <h2 class="fellowship-title">Our Purpose</h2>
            <p class="fellowship-copy">
              To empower young women with practical STEM skills for employment, innovation, and community impact.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- What Fellows Learn -->
  <section class="fellowship-section bg-light">
    <div class="container">
      <div class="row justify-content-center mb-4 mb-md-5">
        <div class="col-lg-8 text-center">
          <span class="fellowship-kicker">Curriculum</span>
          <h2 class="fellowship-title">What Fellows Learn</h2>
          <p class="fellowship-copy">
            Hands-on training across technical and professional skills.
          </p>
        </div>
      </div>
      <div class="fellowship-learn-grid">
        <div class="fellowship-learn-item">
          <div class="fellowship-learn-num">01</div>
          <h4>Digital &amp; Coding</h4>
          <p>Python, web development, data tools, and responsible AI.</p>
        </div>
        <div class="fellowship-learn-item">
          <div class="fellowship-learn-num">02</div>
          <h4>Robotics &amp; Smart Agriculture</h4>
          <p>Electronics, Arduino, IoT, and agricultural automation.</p>
        </div>
        <div class="fellowship-learn-item">
          <div class="fellowship-learn-num">03</div>
          <h4>Agribusiness</h4>
          <p>Modern farming, climate-smart agriculture, and agri-tech.</p>
        </div>
        <div class="fellowship-learn-item">
          <div class="fellowship-learn-num">04</div>
          <h4>Innovation</h4>
          <p>Design thinking, prototyping, and project presentation.</p>
        </div>
        <div class="fellowship-learn-item">
          <div class="fellowship-learn-num">05</div>
          <h4>Employability</h4>
          <p>Communication, leadership, CVs, and career planning.</p>
        </div>
        <div class="fellowship-learn-item">
          <div class="fellowship-learn-num">06</div>
          <h4>Mentorship</h4>
          <p>Guidance from women in STEM and workplace exposure.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 12-Month Journey -->
  <section class="fellowship-section fellowship-journey-band">
    <div class="container">
      <div class="row justify-content-center mb-2">
        <div class="col-lg-8 text-center">
          <span class="fellowship-kicker">Programme Calendar</span>
          <h2 class="fellowship-title">12-Month Journey</h2>
          <p class="fellowship-copy">
            From foundations to a final project showcase.
          </p>
        </div>
      </div>

      <ol class="fellowship-timeline">
        <li class="fellowship-phase">
          <div class="fellowship-phase__marker">01</div>
          <div class="fellowship-phase__card">
            <div class="fellowship-phase__meta">
              <span class="fellowship-phase__range">Months 1–2</span>
              <span class="fellowship-phase__badge">Start</span>
            </div>
            <h4>Foundation</h4>
            <p>Orientation, digital literacy, communication, and career mapping.</p>
          </div>
        </li>
        <li class="fellowship-phase">
          <div class="fellowship-phase__marker">02</div>
          <div class="fellowship-phase__card">
            <div class="fellowship-phase__meta">
              <span class="fellowship-phase__range">Months 3–5</span>
            </div>
            <h4>Technical Skills</h4>
            <p>Coding, electronics, robotics, renewable energy, and agri-tech.</p>
          </div>
        </li>
        <li class="fellowship-phase">
          <div class="fellowship-phase__marker">03</div>
          <div class="fellowship-phase__card">
            <div class="fellowship-phase__meta">
              <span class="fellowship-phase__range">Months 6–8</span>
            </div>
            <h4>Innovation &amp; Application</h4>
            <p>IoT, smart agriculture, design thinking, and prototype building.</p>
          </div>
        </li>
        <li class="fellowship-phase">
          <div class="fellowship-phase__marker">04</div>
          <div class="fellowship-phase__card">
            <div class="fellowship-phase__meta">
              <span class="fellowship-phase__range">Months 9–10</span>
            </div>
            <h4>Employability</h4>
            <p>CV writing, LinkedIn, leadership, proposals, and pitching.</p>
          </div>
        </li>
        <li class="fellowship-phase">
          <div class="fellowship-phase__marker">05</div>
          <div class="fellowship-phase__card">
            <div class="fellowship-phase__meta">
              <span class="fellowship-phase__range">Month 11</span>
            </div>
            <h4>Workplace &amp; Community</h4>
            <p>Mentorship, field exposure, outreach, and project refinement.</p>
          </div>
        </li>
        <li class="fellowship-phase">
          <div class="fellowship-phase__marker">06</div>
          <div class="fellowship-phase__card">
            <div class="fellowship-phase__meta">
              <span class="fellowship-phase__range">Month 12</span>
              <span class="fellowship-phase__badge">Finish</span>
            </div>
            <h4>Final Showcase</h4>
            <p>Project presentation, assessment, graduation, and career transition.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

</x-landing-layout>
