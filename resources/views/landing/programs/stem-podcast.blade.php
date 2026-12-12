<x-landing-layout>

<style>
  .stem-page-section {
    padding: 4em 0;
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

  .stem-intro__kicker {
    display: inline-block;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0077b6;
    margin-bottom: 0.55rem;
  }

  .stem-intro {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 2.5rem;
    align-items: center;
  }

  .stem-intro__media {
    min-height: 380px;
    border-radius: 10px;
    background-size: cover;
    background-position: center;
  }

  .stem-engage {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 2.5rem;
    align-items: center;
  }

  .stem-engage__photos {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
  }

  .stem-engage__photos > div {
    min-height: 300px;
    border-radius: 10px;
    background-size: cover;
    background-position: center;
  }

  .stem-impact {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 2.5rem;
    align-items: center;
  }

  .stem-impact__media {
    min-height: 380px;
    border-radius: 10px;
    background-size: cover;
    background-position: center;
  }

  .stem-section-head {
    max-width: 680px;
    margin-bottom: 2rem;
  }

  .stem-section-head--row {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
    max-width: none;
  }

  .stem-section-head--row .stem-section-head__text {
    max-width: 640px;
  }

  .stem-channel-link {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.92rem;
    font-weight: 600;
    color: #0077b6;
    text-decoration: none;
    white-space: nowrap;
    border-bottom: 1px solid transparent;
    transition: border-color 0.2s ease, color 0.2s ease;
  }

  .stem-channel-link:hover {
    color: #005f8f;
    border-bottom-color: #005f8f;
    text-decoration: none;
  }

  .stem-yt {
    position: relative;
    width: 100%;
    border-radius: 10px;
    overflow: hidden;
    background: #1a2330;
    cursor: pointer;
    isolation: isolate;
  }

  .stem-yt--featured {
    min-height: 420px;
    aspect-ratio: 16 / 9;
  }

  .stem-yt--card {
    aspect-ratio: 16 / 9;
  }

  .stem-yt__thumb {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    transition: transform 0.35s ease;
  }

  .stem-yt:hover .stem-yt__thumb {
    transform: scale(1.04);
  }

  .stem-yt__shade {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0.05) 35%, rgba(0, 0, 0, 0.72) 100%);
  }

  .stem-yt__play {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.96);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.28);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    transition: transform 0.2s ease;
  }

  .stem-yt:hover .stem-yt__play {
    transform: translate(-50%, -50%) scale(1.06);
  }

  .stem-yt__play::after {
    content: "";
    display: block;
    width: 0;
    height: 0;
    border-top: 11px solid transparent;
    border-bottom: 11px solid transparent;
    border-left: 17px solid #0077b6;
    margin-left: 4px;
  }

  .stem-yt__meta {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    padding: 1rem 1.15rem;
    z-index: 2;
    color: #fff;
  }

  .stem-yt__ep {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    opacity: 0.9;
    margin-bottom: 0.25rem;
  }

  .stem-yt__title {
    font-size: 1.05rem;
    font-weight: 600;
    line-height: 1.3;
    margin: 0;
  }

  .stem-yt iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: 0;
  }

  .stem-yt.is-playing .stem-yt__thumb,
  .stem-yt.is-playing .stem-yt__shade,
  .stem-yt.is-playing .stem-yt__play,
  .stem-yt.is-playing .stem-yt__meta {
    display: none;
  }

  .stem-ep-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.25rem;
    margin-top: 1.5rem;
  }

  .stem-ep-card__body {
    padding-top: 0.75rem;
  }

  .stem-ep-card__guest {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: #0077b6;
    margin-bottom: 0.2rem;
  }

  .stem-ep-card__name {
    font-size: 1.05rem;
    font-weight: 600;
    color: #222;
    line-height: 1.35;
    margin: 0;
  }

  .stem-media-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 1.5rem;
    align-items: stretch;
  }

  .stem-media-card {
    display: flex;
    flex-direction: column;
    height: 100%;
  }

  .stem-media-card__copy {
    padding-top: 0.9rem;
  }

  .stem-media-card__label {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #0077b6;
    margin-bottom: 0.3rem;
  }

  .stem-media-card__title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #222;
    margin-bottom: 0.4rem;
  }

  .stem-media-card__text {
    font-size: 1rem;
    font-weight: 300;
    line-height: 1.6;
    color: #555;
    margin: 0;
  }

  @media (max-width: 991.98px) {
    .stem-intro,
    .stem-engage,
    .stem-impact,
    .stem-media-grid {
      grid-template-columns: 1fr;
    }

    .stem-intro__media,
    .stem-impact__media {
      min-height: 280px;
    }

    .stem-engage__photos > div {
      min-height: 220px;
    }

    .stem-yt--featured {
      min-height: 0;
    }
  }

  @media (max-width: 767.98px) {
    .stem-page-section {
      padding: 2.75em 0;
    }

    .stem-page-title {
      font-size: 1.85rem;
    }

    .stem-page-copy {
      font-size: 1.05rem;
    }

    .stem-engage__photos,
    .stem-ep-grid {
      grid-template-columns: 1fr;
    }

    .stem-yt__play {
      width: 56px;
      height: 56px;
    }
  }
</style>

  <div class="hero-wrap2" style="background-image: url('{{ asset('front-end/images/hero_bg.jpg') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>What We Do</span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">The STEM Podcast</h1>
          </div>
        </div>
      </div>
    </div>

  <!-- What We Do -->
  <section class="stem-page-section">
    <div class="container">
      <div class="stem-intro">
        <div>
          <span class="stem-intro__kicker">The STEM Podcast</span>
          <h2 class="stem-page-title">Conversations that open STEM pathways</h2>
          <p class="stem-page-copy">
            Mentorship and role-model engagement play a central role in shaping students' confidence, aspirations, and leadership skills. Through <strong>The STEM Podcast</strong>, Adilisha brings students face-to-face with scientists, innovators, and practitioners whose stories make STEM careers feel real and reachable.
          </p>
        </div>
        <div class="stem-intro__media"
             style="background-image: url({{ asset('front-end/images/stem-podcast-1.jpg') }});"
             role="img"
             aria-label="STEM Podcast guest being interviewed"></div>
      </div>
    </div>
  </section>

  <!-- Episodes -->
  <section class="stem-page-section bg-light" id="episodes">
    <div class="container">
      <div class="stem-section-head stem-section-head--row">
        <div class="stem-section-head__text">
          <span class="stem-intro__kicker">Watch &amp; Listen</span>
          <h2 class="stem-page-title">Episodes from The STEM Podcast</h2>
          <p class="stem-page-copy">
            Meet the guests shaping Africa’s STEM future, from space science and data to leadership and beauty of the mind. Watch featured conversations below, or explore the full channel.
          </p>
        </div>
        <a class="stem-channel-link"
           href="https://www.youtube.com/@THESTEMPODCAST-ll5xf"
           target="_blank"
           rel="noopener noreferrer">
          Visit THE STEM PODCAST
          <span aria-hidden="true">→</span>
        </a>
      </div>

      {{-- Featured episode --}}
      <div class="stem-yt stem-yt--featured js-stem-yt"
           data-youtube-id="hcpBgsz51_k"
           role="button"
           tabindex="0"
           aria-label="Play Episode 2: Navigating the Stars with Dr. Alinda Mashiku">
        <div class="stem-yt__thumb" style="background-image: url('https://i.ytimg.com/vi/hcpBgsz51_k/hqdefault.jpg');"></div>
        <div class="stem-yt__shade"></div>
        <div class="stem-yt__play" aria-hidden="true"></div>
        <div class="stem-yt__meta">
          <span class="stem-yt__ep">Episode 2 · Featured</span>
          <p class="stem-yt__title">Navigating the Stars with Dr. Alinda Mashiku</p>
        </div>
      </div>

      <div class="stem-ep-grid">
        <article class="stem-ep-card">
          <div class="stem-yt stem-yt--card js-stem-yt"
               data-youtube-id="9B0x5eUJyEs"
               role="button"
               tabindex="0"
               aria-label="Play Episode 1 with Moureen Zacharia">
            <div class="stem-yt__thumb" style="background-image: url('https://i.ytimg.com/vi/9B0x5eUJyEs/hqdefault.jpg');"></div>
            <div class="stem-yt__shade"></div>
            <div class="stem-yt__play" aria-hidden="true"></div>
            <div class="stem-yt__meta">
              <span class="stem-yt__ep">Episode 1</span>
              <p class="stem-yt__title">Moureen Zacharia</p>
            </div>
          </div>
          <div class="stem-ep-card__body">
            <div class="stem-ep-card__guest">Guest</div>
            <h3 class="stem-ep-card__name">Opening the series with Moureen Zacharia</h3>
          </div>
        </article>

        <article class="stem-ep-card">
          <div class="stem-yt stem-yt--card js-stem-yt"
               data-youtube-id="j2K3zTDPiyU"
               role="button"
               tabindex="0"
               aria-label="Play Episode 3: Beauty and Brains with Dr. Nyambura Moremi">
            <div class="stem-yt__thumb" style="background-image: url('https://i.ytimg.com/vi/j2K3zTDPiyU/hqdefault.jpg');"></div>
            <div class="stem-yt__shade"></div>
            <div class="stem-yt__play" aria-hidden="true"></div>
            <div class="stem-yt__meta">
              <span class="stem-yt__ep">Episode 3</span>
              <p class="stem-yt__title">Beauty and Brains</p>
            </div>
          </div>
          <div class="stem-ep-card__body">
            <div class="stem-ep-card__guest">Dr. Nyambura Moremi</div>
            <h3 class="stem-ep-card__name">Beauty and Brains, excellence without limits</h3>
          </div>
        </article>

        <article class="stem-ep-card">
          <div class="stem-yt stem-yt--card js-stem-yt"
               data-youtube-id="q-vvW_SQc5s"
               role="button"
               tabindex="0"
               aria-label="Play Episode 4: The Power of Data with Suna Salum">
            <div class="stem-yt__thumb" style="background-image: url('https://i.ytimg.com/vi/q-vvW_SQc5s/hqdefault.jpg');"></div>
            <div class="stem-yt__shade"></div>
            <div class="stem-yt__play" aria-hidden="true"></div>
            <div class="stem-yt__meta">
              <span class="stem-yt__ep">Episode 4</span>
              <p class="stem-yt__title">The Power of Data</p>
            </div>
          </div>
          <div class="stem-ep-card__body">
            <div class="stem-ep-card__guest">Suna Salum</div>
            <h3 class="stem-ep-card__name">How data skills unlock real world opportunity</h3>
          </div>
        </article>

        <article class="stem-ep-card">
          <div class="stem-yt stem-yt--card js-stem-yt"
               data-youtube-id="G1yxvUJVSXw"
               role="button"
               tabindex="0"
               aria-label="Play Episode 5: Safari ya STEM">
            <div class="stem-yt__thumb" style="background-image: url('https://i.ytimg.com/vi/G1yxvUJVSXw/hqdefault.jpg');"></div>
            <div class="stem-yt__shade"></div>
            <div class="stem-yt__play" aria-hidden="true"></div>
            <div class="stem-yt__meta">
              <span class="stem-yt__ep">Episode 5</span>
              <p class="stem-yt__title">Safari ya STEM</p>
            </div>
          </div>
          <div class="stem-ep-card__body">
            <div class="stem-ep-card__guest">Journey episode</div>
            <h3 class="stem-ep-card__name">A journey through STEM learning and possibility</h3>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- STEM TV Africa / Media -->
  <section class="stem-page-section" id="on-air">
    <div class="container">
      <div class="stem-section-head stem-section-head--row">
        <div class="stem-section-head__text">
          <span class="stem-intro__kicker">STEM TV Africa</span>
          <h2 class="stem-page-title">Adilisha on air</h2>
          <p class="stem-page-copy">
            Beyond the podcast, we share our mission on national media. We talk about our programs, STEM competition expansion, and the work happening in our labs and communities.
          </p>
        </div>
        <a class="stem-channel-link"
           href="https://www.youtube.com/@STEMTV-AFRICA"
           target="_blank"
           rel="noopener noreferrer">
          Visit STEM TV Africa
          <span aria-hidden="true">→</span>
        </a>
      </div>

      <div class="stem-media-grid">
        <article class="stem-media-card">
          <div class="stem-yt stem-yt--featured js-stem-yt"
               data-youtube-id="mY1tzxR8yuk"
               role="button"
               tabindex="0"
               aria-label="Play Adilisha media tour video">
            <div class="stem-yt__thumb" style="background-image: url('https://i.ytimg.com/vi/mY1tzxR8yuk/hqdefault.jpg');"></div>
            <div class="stem-yt__shade"></div>
            <div class="stem-yt__play" aria-hidden="true"></div>
            <div class="stem-yt__meta">
              <span class="stem-yt__ep">Media tour</span>
              <p class="stem-yt__title">Adilisha team in the studio</p>
            </div>
          </div>
          <div class="stem-media-card__copy">
            <div class="stem-media-card__label">Wasafi &amp; media partners</div>
            <h3 class="stem-media-card__title">Sharing our mission on national media</h3>
            <p class="stem-media-card__text">
              A studio conversation about Adilisha’s programs, our mission to expand STEM opportunity, and how competitions and partnerships help more young people thrive.
            </p>
          </div>
        </article>

        <article class="stem-media-card">
          <div class="stem-yt stem-yt--card js-stem-yt"
               data-youtube-id="-X1qxKWnlN0"
               role="button"
               tabindex="0"
               aria-label="Play Adilisha STEM lab video"
               style="min-height: 260px;">
            <div class="stem-yt__thumb" style="background-image: url('https://i.ytimg.com/vi/-X1qxKWnlN0/hqdefault.jpg');"></div>
            <div class="stem-yt__shade"></div>
            <div class="stem-yt__play" aria-hidden="true"></div>
            <div class="stem-yt__meta">
              <span class="stem-yt__ep">STEM Labs</span>
              <p class="stem-yt__title">Inside an Adilisha STEM lab</p>
            </div>
          </div>
          <div class="stem-media-card__copy">
            <div class="stem-media-card__label">Hands on learning</div>
            <h3 class="stem-media-card__title">See STEM learning in action</h3>
            <p class="stem-media-card__text">
              A closer look at how Adilisha STEM labs bring practical science and technology learning to life for young people.
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- How We Engage -->
  <section class="stem-page-section bg-light">
    <div class="container">
      <div class="stem-engage">
        <div>
          <span class="stem-intro__kicker">Mentorship &amp; Exposure</span>
          <h2 class="stem-page-title">How We Engage</h2>
          <p class="stem-page-copy">
            Through structured mentorship programs, career talks, school visits, and digital platforms, students interact with professionals and STEM practitioners who provide guidance, inspiration, and exposure to real world career pathways on campus and online through our podcast.
          </p>
        </div>
        <div class="stem-engage__photos">
          <div style="background-image: url({{ asset('front-end/images/stem-podcast-2.jpg') }});"
               role="img"
               aria-label="Students engaging during a STEM learning session"></div>
          <div style="background-image: url({{ asset('front-end/images/stem-podcast-4.jpg') }});"
               role="img"
               aria-label="Young women participating in a STEM discussion"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Impact -->
  <section class="stem-page-section">
    <div class="container">
      <div class="stem-impact">
        <div class="stem-impact__media"
             style="background-image: url({{ asset('front-end/images/stem-podcast-3.jpg') }});"
             role="img"
             aria-label="Young learner inspired through STEM engagement"></div>
        <div>
          <span class="stem-intro__kicker">Outcomes</span>
          <h2 class="stem-page-title">Impact</h2>
          <p class="stem-page-copy">
            This work addresses social and cultural barriers, supports personal development, and encourages girls to envision and pursue futures in science and technology. It starts with one story, one classroom, and one conversation at a time.
          </p>
        </div>
      </div>
    </div>
  </section>

<script>
  (function () {
    function playStemVideo(el) {
      if (!el || el.classList.contains('is-playing')) return;
      var id = el.getAttribute('data-youtube-id');
      if (!id) return;
      var iframe = document.createElement('iframe');
      iframe.src = 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0';
      iframe.title = el.getAttribute('aria-label') || 'YouTube video';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      iframe.allowFullscreen = true;
      iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
      el.classList.add('is-playing');
      el.appendChild(iframe);
    }

    document.querySelectorAll('.js-stem-yt').forEach(function (el) {
      el.addEventListener('click', function () {
        playStemVideo(el);
      });
      el.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          playStemVideo(el);
        }
      });
    });
  })();
</script>

</x-landing-layout>
