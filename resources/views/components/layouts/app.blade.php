{{--
    This layout now delegates to the organized admin_dashboard layout.
    All partials are in: components/layouts/admin_dashboard/partials/
        - sidebar.blade.php   → Sidebar navigation
        - navbar.blade.php    → Top header bar
        - footer.blade.php    → Page footer
        - header.blade.php    → Scripts & JS events
--}}
@include('components.layouts.admin_dashboard.app')
