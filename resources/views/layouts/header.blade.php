<style>
  /* Multi-level flyout navbar dropdowns */
  #ftco-navbar .dropdown-menu {
    padding: 0;
    margin-top: 0;
    border: 1px solid #eef1f4;
    border-radius: 4px;
    background: #ffffff;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.1);
    min-width: 230px;
  }

  #ftco-navbar .dropdown-menu .dropdown-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 20px;
    font-size: 14px;
    font-weight: 500;
    color: #1f2937 !important;
    opacity: 1 !important;
    background: #ffffff;
    border-bottom: 1px solid #f1f3f5;
    border-left: 3px solid transparent;
    white-space: nowrap;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
  }

  #ftco-navbar .dropdown-menu .dropdown-item span {
    color: inherit !important;
    opacity: 1 !important;
  }

  #ftco-navbar .dropdown-menu > .dropdown-item:last-child,
  #ftco-navbar .dropdown-menu > .dropdown-submenu:last-child > .dropdown-item {
    border-bottom: none;
  }

  #ftco-navbar .dropdown-menu .dropdown-item:hover,
  #ftco-navbar .dropdown-menu .dropdown-item:focus,
  #ftco-navbar .dropdown-submenu:hover > .dropdown-item,
  #ftco-navbar .dropdown-submenu.show > .dropdown-item {
    background-color: #f3f5f7;
    color: #126cbf !important;
    border-left-color: #126cbf;
  }

  #ftco-navbar .dropdown-submenu {
    position: relative;
  }

  #ftco-navbar .dropdown-submenu > .dropdown-item .submenu-chevron {
    margin-left: 16px;
    font-size: 13px;
    line-height: 1;
    color: #6b7280;
    transition: transform 0.15s ease, color 0.15s ease;
  }

  #ftco-navbar .dropdown-submenu:hover > .dropdown-item .submenu-chevron,
  #ftco-navbar .dropdown-submenu.show > .dropdown-item .submenu-chevron {
    color: #126cbf;
  }

  #ftco-navbar .dropdown-submenu > .dropdown-menu {
    display: none;
    position: absolute;
    top: -1px;
    left: 100%;
    margin-left: 0;
    min-width: 225px;
    z-index: 1001;
  }

  /* Open flyout to the left on rightmost nav item to avoid viewport overflow */
  #ftco-navbar .dropdown-submenu.submenu-left > .dropdown-menu {
    left: auto;
    right: 100%;
  }

  @media (min-width: 992px) {
    #ftco-navbar .nav-item.dropdown:hover > .dropdown-menu {
      display: block;
    }

    #ftco-navbar .dropdown-submenu:hover > .dropdown-menu {
      display: block;
    }
  }

  @media (max-width: 991.98px) {
    #ftco-navbar .dropdown-menu {
      box-shadow: none;
      border: none;
      border-top: 1px solid #f1f3f5;
    }

    #ftco-navbar .dropdown-submenu > .dropdown-menu {
      position: static;
      box-shadow: none;
      border: none;
      background: #f8fafc;
      padding-left: 14px;
    }

    #ftco-navbar .dropdown-submenu.show > .dropdown-menu {
      display: block;
    }

    #ftco-navbar .dropdown-submenu.show > .dropdown-item .submenu-chevron {
      transform: rotate(90deg);
    }
  }
</style>

<nav class="navbar navbar-expand-lg ftco_navbar ftco-navbar-light" id="ftco-navbar">
  <div class="container">

    <a class="navbar-brand" href="{{ route('home') }}">
      <img src="{{ asset('front-end/images/logo/logo-light.png') }}" alt="Logo" class="logo logo-light" decoding="async" fetchpriority="high">
      <img src="{{ asset('front-end/images/logo/logo-dark.png') }}" alt="Logo" class="logo logo-dark" decoding="async" fetchpriority="high">
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse"
      data-target="#ftco-nav" aria-controls="ftco-nav"
      aria-expanded="false" aria-label="Toggle navigation">
      <span class="oi oi-menu text-primary"></span>
    </button>

    <div class="collapse navbar-collapse" id="ftco-nav">
      <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="javascript:void(0)"
             id="dropdown-who" data-toggle="dropdown"
             aria-haspopup="true" aria-expanded="false">
            Who We Are
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdown-who">
            <a class="dropdown-item" href="{{ route('about-us') }}">About Adilisha</a>
            <div class="dropdown-submenu submenu-left">
              <a class="dropdown-item js-submenu-toggle" href="javascript:void(0)" aria-haspopup="true" aria-expanded="false">
                <span>Leadership</span>
                <span class="submenu-chevron" aria-hidden="true">&#8250;</span>
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('board-of-directors') }}">Board of Directors</a>
                <a class="dropdown-item" href="{{ route('our-team') }}">Our Team</a>
              </div>
            </div>
            <a class="dropdown-item" href="{{ route('agenda-2049') }}">Adilisha Agenda 2049</a>
            <a class="dropdown-item" href="{{ route('impact.stories') }}">Our Impact</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="javascript:void(0)"
             id="dropdown-what" data-toggle="dropdown"
             aria-haspopup="true" aria-expanded="false">
            What We Do
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdown-what">
            <div class="dropdown-submenu submenu-left">
              <a class="dropdown-item js-submenu-toggle" href="{{ route('what-we-do.stem-clubs') }}" aria-haspopup="true" aria-expanded="false">
                <span>In School STEM Clubs</span>
                <span class="submenu-chevron" aria-hidden="true">&#8250;</span>
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('what-we-do.stem-clubs') }}#vutamdogo">Vutamdogo</a>
                <a class="dropdown-item" href="{{ route('what-we-do.stem-clubs') }}#chomoza">Chomoza STEM Project</a>
              </div>
            </div>
            <a class="dropdown-item" href="{{ route('what-we-do.stem-labs') }}">Building STEM Labs</a>
            <a class="dropdown-item" href="{{ route('what-we-do.teacher-training') }}">Teachers Training</a>
            <a class="dropdown-item" href="{{ route('what-we-do.stem-podcast') }}">The STEM Podcast</a>
            <a class="dropdown-item" href="{{ route('what-we-do.stem-fellowship') }}">STEM Fellowship</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="javascript:void(0)"
             id="dropdown-resources" data-toggle="dropdown"
             aria-haspopup="true" aria-expanded="false">
            Join us
          </a>
          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown-resources">
            <a class="dropdown-item" href="{{ route('blog') }}"><strong>Blog</strong></a>
            <div class="dropdown-submenu submenu-left">
              <a class="dropdown-item js-submenu-toggle" href="javascript:void(0)" aria-haspopup="true" aria-expanded="false">
                <span>Resources</span>
                <span class="submenu-chevron" aria-hidden="true">&#8250;</span>
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('events') }}">STEM Workshops &amp; Events</a>
                <a class="dropdown-item" href="{{ route('resources.gallery') }}">Gallery</a>
                <a class="dropdown-item" href="{{ route('resources.reports') }}">Publications</a>
              </div>
            </div>
            <!-- <a class="dropdown-item" href="{{ route('resources.carrier') }}">Career Opportunities</a> -->
            <a class="dropdown-item" href="{{ route('resources.recruit') }}">Recruitment Portal</a>
            <a class="dropdown-item" href="{{ route('contact') }}">Contact Us</a>
          </div>
        </li>

      </ul>
    </div>
  </div>
</nav>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const submenuToggles = document.querySelectorAll('#ftco-navbar .js-submenu-toggle');

    submenuToggles.forEach(function (toggle) {
      toggle.addEventListener('click', function (event) {
        const isDesktop = window.innerWidth >= 992;
        const href = toggle.getAttribute('href');

        // On desktop, allow real links (like In School STEM Clubs) to navigate; block void links
        if (isDesktop && href && href !== 'javascript:void(0)') {
          return;
        }

        event.preventDefault();
        event.stopPropagation();

        const parentSubmenu = toggle.closest('.dropdown-submenu');
        if (!parentSubmenu) return;

        const isOpen = parentSubmenu.classList.contains('show');
        const siblingSubmenus = parentSubmenu.parentElement.querySelectorAll(':scope > .dropdown-submenu.show');
        siblingSubmenus.forEach(function (el) {
          if (el !== parentSubmenu) {
            el.classList.remove('show');
            const siblingToggle = el.querySelector(':scope > .js-submenu-toggle');
            if (siblingToggle) siblingToggle.setAttribute('aria-expanded', 'false');
          }
        });

        parentSubmenu.classList.toggle('show', !isOpen);
        toggle.setAttribute('aria-expanded', String(!isOpen));
      });
    });

    // Reset open submenus when closing top-level dropdowns
    document.addEventListener('click', function (event) {
      if (!event.target.closest('#ftco-navbar')) {
        document.querySelectorAll('#ftco-navbar .dropdown-submenu.show').forEach(function (el) {
          el.classList.remove('show');
          const t = el.querySelector(':scope > .js-submenu-toggle');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
      }
    });
  });
</script>
