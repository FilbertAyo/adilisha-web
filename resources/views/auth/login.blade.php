<x-guest-layout>
  <link rel="stylesheet" href="{{ asset('dashboard/dist/assets/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('dashboard/dist/assets/fonts/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('dashboard/dist/assets/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('dashboard/dist/assets/fonts/material.css') }}">
  <link rel="stylesheet" href="{{ asset('dashboard/dist/assets/css/style.css') }}" id="main-style-link">
  <link rel="stylesheet" href="{{ asset('dashboard/dist/assets/css/style-preset.css') }}">

  <div class="auth-main">
    <div class="auth-wrapper v3">
      <div class="auth-form">
        <div class="auth-header">
          <a href="{{ url('/') }}">
            <img src="{{ asset('front-end/images/logo/logo-dark.png') }}" alt="Logo" style="height: 50px;">
          </a>
        </div>

        <div class="card my-5">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-4">
              <h3 class="mb-0"><b>Login - Website</b></h3>
              @if (Route::has('register'))
                <a href="{{ route('register') }}" class="link-primary">Don't have an account?</a>
              @endif
            </div>

            @if (session('status'))
              <div class="alert alert-success mb-3" role="alert">
                {{ session('status') }}
              </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
              @csrf

              <div class="form-group mb-3">
                <label class="form-label" for="email">Email Address</label>
                <input
                  id="email"
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  class="form-control @error('email') is-invalid @enderror"
                  placeholder="Email Address"
                  required
                  autofocus
                  autocomplete="username"
                >
                @error('email')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="form-group mb-3">
                <label class="form-label" for="password">Password</label>
                <input
                  id="password"
                  type="password"
                  name="password"
                  class="form-control @error('password') is-invalid @enderror"
                  placeholder="Password"
                  required
                  autocomplete="current-password"
                >
                @error('password')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-flex mt-1 justify-content-between">
                <div class="form-check">
                  <input
                    id="remember_me"
                    type="checkbox"
                    class="form-check-input input-primary"
                    name="remember"
                    {{ old('remember') ? 'checked' : '' }}
                  >
                  <label class="form-check-label text-muted" for="remember_me">Keep me signed in</label>
                </div>

                @if (Route::has('password.request'))
                  <a href="{{ route('password.request') }}" class="text-secondary f-w-400">Forgot Password?</a>
                @endif
              </div>

              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">Login</button>
              </div>
            </form>

          </div>
        </div>

        <div class="auth-footer row">
          <div class="col my-1">
            <p class="m-0">Copyright &copy; <a href="{{ url('/') }}">Adilisha</a></p>
          </div>
         
        </div>
      </div>
    </div>
  </div>
</x-guest-layout>