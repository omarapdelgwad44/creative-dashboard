@php
    use App\Settings\GeneralSettings;
    use Illuminate\Support\Facades\Storage;
    $general = app(GeneralSettings::class);
    $brandName1 = $general->brand_name_1 ?? 'Creative';
    $brandName2 = $general->brand_name_2 ?? 'Dash';
    $brandIcon  = $general->brand_icon ?? 'bi-lightning-charge-fill';
@endphp
<aside class="sidebar">
    <div class="sidebar-brand">
        @if($general->site_logo)
            <img src="{{ Storage::url($general->site_logo) }}" alt="Logo" style="height: 32px; width: auto; max-width: 100%;">
        @else
            <i class="bi {{ $brandIcon }} text-primary fs-4"></i>
            <span>{{ $brandName1 }}<strong class="text-primary">{{ $brandName2 }}</strong></span>
        @endif
    </div>

    <div class="sidebar-section-label">{{ __('dashboard.main') }}</div>

    <div class="menu-item">
        <a href="{{ route('dashboard.index') }}" class="menu-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2 menu-icon"></i>
            <span>{{ __('dashboard.home') }}</span>
        </a>
    </div>

    <div class="sidebar-section-label">{{ __('dashboard.management') }}</div>

    @can('view_users')
    <div class="menu-item">
        <a href="{{ route('dashboard.users.index') }}" class="menu-link {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}">
            <i class="bi bi-people menu-icon"></i>
            <span>{{ __('dashboard.users_management') }}</span>
        </a>
    </div>
    @endcan

    @can('view_roles')
    <div class="menu-item">
        <a href="{{ route('dashboard.roles.index') }}" class="menu-link {{ request()->routeIs('dashboard.roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock menu-icon"></i>
            <span>{{ __('dashboard.roles_management') }}</span>
        </a>
    </div>
    @endcan

    @can('view_faqs')
    <div class="menu-item">
        <a href="{{ route('dashboard.faqs.index') }}" class="menu-link {{ request()->routeIs('dashboard.faqs.*') ? 'active' : '' }}">
            <i class="bi bi-chat-square-quote menu-icon"></i>
            <span>{{ __('dashboard.faqs_management') }}</span>
        </a>
    </div>
    @endcan

    <div class="sidebar-section-label mt-2">{{ __('dashboard.e_commerce') }}</div>

    @can('view_brands')
    <div class="menu-item">
        <a href="{{ route('dashboard.brands.index') }}" class="menu-link {{ request()->routeIs('dashboard.brands.*') ? 'active' : '' }}">
            <i class="bi bi-tags menu-icon"></i>
            <span>{{ __('dashboard.brands') }}</span>
        </a>
    </div>
    @endcan

    @can('view_products')
    <div class="menu-item">
        <a href="{{ route('dashboard.products.index') }}" class="menu-link {{ request()->routeIs('dashboard.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam menu-icon"></i>
            <span>{{ __('dashboard.products') }}</span>
        </a>
    </div>
    @endcan

    <div class="sidebar-section-label mt-2">{{ __('dashboard.system') }}</div>

    @can('view_settings')
    <div class="menu-item">
        <a href="{{ route('dashboard.settings.index') }}" class="menu-link {{ request()->routeIs('dashboard.settings.*') ? 'active' : '' }}">
            <i class="bi bi-sliders menu-icon"></i>
            <span>{{ __('dashboard.settings') }}</span>
        </a>
    </div>
    @endcan

    <div class="menu-item mt-auto">
        <form method="POST" action="{{ route('logout') }}" id="logout-form">
            @csrf
        </form>
        <a href="#" class="menu-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right menu-icon text-danger"></i>
            <span class="text-danger">{{ __('dashboard.logout') }}</span>
        </a>
    </div>
</aside>
