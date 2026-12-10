<style>
  .impact-mission-card {
    position: relative;
    border-radius: 22px;
    overflow: hidden;
    min-height: 420px;
    display: flex;
    align-items: center;
    justify-content: center;
    /* Use template-neutral overlay + template primary tint */
    background-image: linear-gradient(135deg, rgba(0, 0, 0, 0.44) 0%, rgba(0, 119, 182, 0.22) 100%), url('/front-end/images/impact-bg.jpg');
    background-size: cover;
    background-position: center;
    color: #fff;
    box-shadow: 0px 3px 66px -24px rgba(0, 0, 0, 0.25);
  }

  .impact-mission-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.45) 0%, rgba(0, 0, 0, 0.12) 58%, rgba(0, 0, 0, 0.18) 100%);
  }

  .impact-mission-content {
    position: relative;
    z-index: 1;
    text-align: center;
    max-width: 760px;
    padding: 2.2rem;
  }

  .impact-mission-title {
    color: #fff;
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 0.85rem;
  }

  .impact-mission-copy {
    color: rgba(255, 255, 255, 0.92);
    font-size: 1.35rem;
    margin-bottom: 1.75rem;
  }

  .impact-mission-btn {
    border-radius: 10px;
    padding: 0.85rem 2rem;
    font-weight: 600;
    letter-spacing: 0.01em;
  }

  .impact-card-copy {
    margin-bottom: 0;
    color: #59657a;
    font-size: 0.94rem;
  }

  /* KPI cards with image + centered number */
  .impact-kpi-card {
    box-shadow: none !important;
    -webkit-box-shadow: none !important;
    margin-bottom: 0 !important;
  }

  .impact-kpi-card .impact-img-slot {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    width: 100%;
    background: #eef3f7;
    border-bottom: 1px dashed #b7c6d6;
    color: #6b7c8f;
    text-align: center;
    text-decoration: none;
  }

  .impact-kpi-card .impact-img-slot:hover {
    color: #3d4f63;
    text-decoration: none;
  }

  .impact-kpi-card .impact-img-slot__name {
    font-size: 1.05rem;
    font-weight: 700;
    color: #3d4f63;
    margin-bottom: 0.25rem;
  }

  .impact-kpi-card .impact-img-slot__hint {
    font-size: 0.82rem;
    color: #7a8b9c;
  }

  .impact-kpi-card .text {
    text-align: center;
  }

  /* Tighten gap between impact cards and the video below */
  section.ftco-section.impact-section {
    padding-bottom: 1.5em;
  }

  @media (min-width: 768px) {
    .impact-kpi-card .text {
      width: 100% !important;
      margin: 0 !important;
      margin-top: 0 !important;
      background: transparent !important;
    }
  }

  .impact-kpi-number {
    font-size: 2.35rem;
    font-weight: 700;
    line-height: 1;
    margin: 12px 0 16px;
    color: #0077b6;
  }

  .impact-cta-wrap {
    border-top: 1px solid #e8edf4;
    padding-top: 1.75rem;
  }

  @media (max-width: 767.98px) {
    .impact-mission-card {
      min-height: 350px;
    }

    .impact-mission-content {
      padding: 1.5rem;
    }

    .impact-mission-title {
      font-size: 1.65rem;
    }

    .impact-mission-copy {
      font-size: 1.05rem;
      margin-bottom: 1.2rem;
    }
  }
</style>

<section class="ftco-section impact-section">
  <div class="container">
    <div class="row mb-4 pb-2">
      <div class="col-md-12 heading-section ftco-animate">
        <h2 class="text-secondary mb-2">Our Impact</h2>
      </div>
    </div>

    <div class="row mb-5">
      <div class="col-12 ftco-animate">
        <div class="impact-mission-card">
          <div class="impact-mission-content">
            <h3 class="impact-mission-title pt-5 mt-5">We have improved equitable access to quality STEM education,</h3>
            <p class="impact-mission-copy">
              leading to higher STEM career participation, innovation, and sustainable development.
            </p>
            <a href="{{ route('impact.stories') }}" class="btn btn-primary impact-mission-btn">
              View Impact Stories <span class="ion-ios-arrow-forward ml-2"></span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-12 ftco-animate">
        <p class="text-muted mb-0" style="font-size: 1.25rem; ">Tangible reach delivered through our programs over the last decade.</p>
      </div>
    </div>

    <div class="row">
      <div class="col-sm-6 col-lg-4 d-flex mb-4 ftco-animate">
        <div class="blog-entry align-self-stretch w-100 impact-kpi-card">
          <a href="{{ route('impact.stories') }}" class="impact-img-slot" aria-label="STEM Labs Established">
            <span class="impact-img-slot__name">Image 1</span>
            <span class="impact-img-slot__hint">Place impact image here</span>
          </a>
          <div class="text p-4 d-block">
            <div class="impact-kpi-number">4</div>
            <h3 class="heading">STEM Labs Established</h3>
            <p class="impact-card-copy">Physical spaces built to strengthen practical science and technology learning.</p>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-4 d-flex mb-4 ftco-animate">
        <div class="blog-entry align-self-stretch w-100 impact-kpi-card">
          <a href="{{ route('impact.stories') }}" class="impact-img-slot" aria-label="Active STEM Clubs">
            <span class="impact-img-slot__name">Image 2</span>
            <span class="impact-img-slot__hint">Place impact image here</span>
          </a>
          <div class="text p-4 d-block">
            <div class="impact-kpi-number">200</div>
            <h3 class="heading">Active STEM Clubs</h3>
            <p class="impact-card-copy">School clubs driving regular student participation in applied STEM activities.</p>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-4 d-flex mb-4 ftco-animate">
        <div class="blog-entry align-self-stretch w-100 impact-kpi-card">
          <a href="{{ route('impact.stories') }}" class="impact-img-slot" aria-label="Students Mentored">
            <span class="impact-img-slot__name">Image 3</span>
            <span class="impact-img-slot__hint">Place impact image here</span>
          </a>
          <div class="text p-4 d-block">
            <div class="impact-kpi-number">3,995</div>
            <h3 class="heading">Students Mentored</h3>
            <p class="impact-card-copy">Learners connected with mentors and career-focused STEM role models.</p>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-4 d-flex mb-4 ftco-animate">
        <div class="blog-entry align-self-stretch w-100 impact-kpi-card">
          <a href="{{ route('impact.stories') }}" class="impact-img-slot" aria-label="Community Members Reached">
            <span class="impact-img-slot__name">Image 4</span>
            <span class="impact-img-slot__hint">Place impact image here</span>
          </a>
          <div class="text p-4 d-block">
            <div class="impact-kpi-number">7k+</div>
            <h3 class="heading">Community Members Reached</h3>
            <p class="impact-card-copy">Parents, leaders, and local stakeholders engaged through STEM initiatives.</p>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-4 d-flex mb-4 ftco-animate">
        <div class="blog-entry align-self-stretch w-100 impact-kpi-card">
          <a href="{{ route('impact.stories') }}" class="impact-img-slot" aria-label="Pupils Supported">
            <span class="impact-img-slot__name">Image 5</span>
            <span class="impact-img-slot__hint">Place impact image here</span>
          </a>
          <div class="text p-4 d-block">
            <div class="impact-kpi-number">15k+</div>
            <h3 class="heading">Pupils Supported</h3>
            <p class="impact-card-copy">Children strengthened with essential foundational literacy and numeracy skills.</p>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-4 d-flex mb-4 ftco-animate">
        <div class="blog-entry align-self-stretch w-100 impact-kpi-card">
          <a href="{{ route('impact.stories') }}" class="impact-img-slot" aria-label="Increase in Girls' Participation">
            <span class="impact-img-slot__name">Image 6</span>
            <span class="impact-img-slot__hint">Place impact image here</span>
          </a>
          <div class="text p-4 d-block">
            <div class="impact-kpi-number">60%</div>
            <h3 class="heading">Increase in Girls' Participation</h3>
            <p class="impact-card-copy">Progress in advancing gender equity across STEM learning opportunities.</p>
          </div>
        </div>
      </div>
    </div>

  

  </div>
</section>