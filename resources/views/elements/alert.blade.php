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

<style>
    .notifier-container {
        z-index: 2000 !important;
    }
</style>

<script id="app-notifications-json" type="application/json">@json($notifications)</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.notifier || typeof window.notifier.show !== 'function') {
            return;
        }

        const notifications = JSON.parse(
            document.getElementById('app-notifications-json')?.textContent || '[]'
        );
        notifications.forEach(function (notification) {
            window.notifier.show(
                notification.title,
                notification.message,
                notification.variant,
                '',
                4000
            );
        });
    });
</script>