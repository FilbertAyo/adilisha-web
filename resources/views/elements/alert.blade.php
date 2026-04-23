@php
    $notifications = collect([
        session('success') ? [
            'title' => 'Success',
            'message' => session('success'),
            'variant' => 'success',
            'icon' => 'ti ti-circle-check',
        ] : null,
        session('error') ? [
            'title' => 'Error',
            'message' => session('error'),
            'variant' => 'danger',
            'icon' => 'ti ti-alert-triangle',
        ] : null,
    ])->filter()->values();
@endphp

@if($notifications->isNotEmpty())
    <style>
        .app-notification-container {
            z-index: 1090;
        }

        .app-notification {
            min-width: 320px;
            max-width: 420px;
            border: 0;
            border-left: 4px solid transparent;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        }

        .app-notification-success {
            border-left-color: var(--bs-success);
        }

        .app-notification-danger {
            border-left-color: var(--bs-danger);
        }

        .app-notification .app-notification-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .app-notification-success .app-notification-icon {
            color: var(--bs-success);
            background: rgba(var(--bs-success-rgb), 0.15);
        }

        .app-notification-danger .app-notification-icon {
            color: var(--bs-danger);
            background: rgba(var(--bs-danger-rgb), 0.15);
        }
    </style>

    <div class="toast-container position-fixed top-0 end-0 p-3 app-notification-container">
        @foreach($notifications as $notification)
            <div
                class="toast app-notification app-notification-{{ $notification['variant'] }} mb-2"
                role="alert"
                aria-live="assertive"
                aria-atomic="true"
                data-bs-autohide="true"
                data-bs-delay="4000"
            >
                <div class="toast-header border-0">
                    <span class="app-notification-icon me-2">
                        <i class="{{ $notification['icon'] }}"></i>
                    </span>
                    <strong class="me-auto">{{ $notification['title'] }}</strong>
                    <small class="text-muted">now</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body pt-0">
                    {{ $notification['message'] }}
                </div>
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.bootstrap || !window.bootstrap.Toast) {
                return;
            }

            document.querySelectorAll('.app-notification').forEach(function (toastElement) {
                new window.bootstrap.Toast(toastElement).show();
            });
        });
    </script>
@endif