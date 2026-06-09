<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <a href="{{ url('/') }}" class="text-primary">
      <img src="{{ asset('front-end/images/logo/logo-dark.png') }}"
           class="img-fluid logo-lg"
           alt="Adilisha"
           style="height: 50px; width: auto; padding: 5px 26px;">
    </a>

    <div class="navbar-content">
      <ul class="pc-navbar">

        <!-- Dashboard -->
        <li class="pc-item">
          <a href="{{ route('dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>

        <li class="pc-item">
          <a href="{{ route('admin.workshops.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-calendar"></i></span>
            <span class="pc-mtext">Events</span>
          </a>
        </li>

        <!-- About -->
        <li class="pc-item">
          <a href="{{ route('admin.team.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-users"></i></span>
            <span class="pc-mtext">Team</span>
          </a>
        </li>

        <!-- Resources -->
        <li class="pc-item pc-hasmenu">
          <a href="#!" class="pc-link">
            <span class="pc-micon"><i class="ti ti-book"></i></span>
            <span class="pc-mtext">Resources</span>
            <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
          </a>

          <ul class="pc-submenu">

            <!-- Gallery -->
            <li class="pc-item">
              <a href="{{ route('admin.gallery.index') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-photo"></i></span>
                <span class="pc-mtext">Gallery</span>
              </a>
            </li>

            <li class="pc-item">
              <a href="{{ route('admin.blog.index') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-pencil"></i></span>
                <span class="pc-mtext">Blog</span>
              </a>
            </li>

            <li class="pc-item">
              <a href="{{ route('admin.reports.index') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-file-text"></i></span>
                <span class="pc-mtext">Publications</span>
              </a>
            </li>

            <li class="pc-item">
              <a href="{{ route('admin.publication-access-requests.index') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-lock-access"></i></span>
                <span class="pc-mtext">Access Requests</span>
              </a>
            </li>

      
          </ul>
        </li>

        <li class="pc-item pc-hasmenu">
              <a href="#!" class="pc-link">
                <span class="pc-micon"><i class="ti ti-briefcase"></i></span>
                <span class="pc-mtext">Recruitment</span>
                <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
              </a>
              <ul class="pc-submenu">
                <li class="pc-item">
                  <a href="{{ route('admin.recruitment.jobs.index') }}" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-briefcase"></i></span>
                    <span class="pc-mtext">Jobs</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('admin.recruitment.applications.index') }}" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-file-text"></i></span>
                    <span class="pc-mtext">Applications</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('admin.recruitment.applications.index', ['status' => 'hired']) }}" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-circle-check"></i></span>
                    <span class="pc-mtext">Hires</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('admin.recruitment.interviews.index') }}" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-writing"></i></span>
                    <span class="pc-mtext">Interviews</span>
                  </a>
                </li>
              </ul>
            </li>

        <li class="pc-item">
          <a href="{{ route('admin.partnership-proposals.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-key"></i></span>
            <span class="pc-mtext">Partnerships</span>
          </a>
        </li>

        <!-- Impact -->
        <li class="pc-item">
          <a href="{{ route('admin.impact.stories.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-trophy"></i></span>
            <span class="pc-mtext">Impact</span>
          </a>
        </li>

        <!-- Settings -->
        <li class="pc-item pc-hasmenu">
          <a href="#!" class="pc-link">
            <span class="pc-micon"><i class="ti ti-settings"></i></span>
            <span class="pc-mtext">Settings</span>
            <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
          </a>
          <ul class="pc-submenu">
            <li class="pc-item">
              <a href="{{ route('admin.users.index') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-users"></i></span>
                <span class="pc-mtext">Users</span>
              </a>
            </li>
            <li class="pc-item">
              <a href="{{ route('admin.activities.index') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-history"></i></span>
                <span class="pc-mtext">Activities</span>
              </a>
            </li>
            <li class="pc-item">
              <a href="https://www.adilisha.or.tz:2083/cpsess5215096473/frontend/jupiter/email_accounts/index.html#/list" class="pc-link" target="_blank" rel="noopener noreferrer">
                <span class="pc-micon"><i class="ti ti-mail"></i></span>
                <span class="pc-mtext">Emails config</span>
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>
