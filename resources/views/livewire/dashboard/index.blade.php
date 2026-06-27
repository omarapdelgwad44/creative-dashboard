<div>
    @section('page_title', __('dashboard.home'))

    {{-- ===== HERO WELCOME BANNER ===== --}}
    <div class="hero-banner mb-4">
        <div class="hero-content">
            <div>
                <p class="hero-greeting">{{ now()->hour < 12 ? '☀️ '.__('dashboard.good_morning') : (now()->hour < 17 ? '🌤️ '.__('dashboard.good_afternoon') : '🌙 '.__('dashboard.good_evening')) }},</p>
                <h1 class="hero-title">{{ auth()->user()->name }}</h1>
                <p class="hero-subtitle">{{ __('dashboard.hero_subtitle') }}</p>
            </div>
            <div class="hero-date">
                <div class="hero-date-day">{{ now()->format('d') }}</div>
                <div>
                    <div class="fw-bold">{{ now()->format('l') }}</div>
                    <div class="text-white-50 small">{{ now()->format('F Y') }}</div>
                </div>
            </div>
        </div>
        <div class="hero-decoration"></div>
    </div>

    {{-- ===== STATS CARDS ===== --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card stat-card-1">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div class="stat-value">{{ number_format($stats['users']) }}</div>
                <div class="stat-label">{{ __('dashboard.total_users') }}</div>
                <div class="stat-trend"><i class="bi bi-arrow-up-right me-1"></i>{{ __('dashboard.registered_users') }}</div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card stat-card-2">
                <div class="stat-icon"><i class="bi bi-shield-check"></i></div>
                <div class="stat-value">{{ number_format($stats['roles']) }}</div>
                <div class="stat-label">{{ __('dashboard.total_roles') }}</div>
                <div class="stat-trend"><i class="bi bi-arrow-up-right me-1"></i>{{ __('dashboard.access_roles') }}</div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card stat-card-3">
                <div class="stat-icon"><i class="bi bi-tags"></i></div>
                <div class="stat-value">{{ number_format($stats['brands']) }}</div>
                <div class="stat-label">{{ __('dashboard.total_brands') }}</div>
                <div class="stat-trend"><i class="bi bi-arrow-up-right me-1"></i>{{ __('dashboard.registered_brands') }}</div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card stat-card-4">
                <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                <div class="stat-value">{{ number_format($stats['products']) }}</div>
                <div class="stat-label">{{ __('dashboard.total_products') }}</div>
                <div class="stat-trend"><i class="bi bi-arrow-up-right me-1"></i>{{ __('dashboard.listed_products') }}</div>
            </div>
        </div>
    </div>

    {{-- ===== QUICK ACTIONS + RECENT USERS ===== --}}
    <div class="row g-4 mb-4">

        {{-- Quick Actions --}}
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-lightning-charge me-2 text-primary"></i>{{ __('dashboard.quick_actions') }}</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-2">
                        @can('create_users')
                        <a href="{{ route('dashboard.users.index') }}" class="btn btn-light rounded-3 text-start d-flex align-items-center gap-3 p-3">
                            <div class="rounded-3 p-2 bg-primary bg-opacity-10"><i class="bi bi-person-plus text-primary"></i></div>
                            <div><div class="fw-semibold small">{{ __('dashboard.add_new_user') }}</div><div class="text-muted" style="font-size:11px;">{{ __('dashboard.manage_users') }}</div></div>
                            <i class="bi bi-chevron-right ms-auto text-muted"></i>
                        </a>
                        @endcan
                        @can('create_brands')
                        <a href="{{ route('dashboard.brands.index') }}" class="btn btn-light rounded-3 text-start d-flex align-items-center gap-3 p-3">
                            <div class="rounded-3 p-2 bg-success bg-opacity-10"><i class="bi bi-tags text-success"></i></div>
                            <div><div class="fw-semibold small">{{ __('dashboard.add_new_brand') }}</div><div class="text-muted" style="font-size:11px;">{{ __('dashboard.manage_brands') }}</div></div>
                            <i class="bi bi-chevron-right ms-auto text-muted"></i>
                        </a>
                        @endcan
                        @can('create_products')
                        <a href="{{ route('dashboard.products.index') }}" class="btn btn-light rounded-3 text-start d-flex align-items-center gap-3 p-3">
                            <div class="rounded-3 p-2 bg-warning bg-opacity-10"><i class="bi bi-box-seam text-warning"></i></div>
                            <div><div class="fw-semibold small">{{ __('dashboard.add_new_product') }}</div><div class="text-muted" style="font-size:11px;">{{ __('dashboard.manage_products') }}</div></div>
                            <i class="bi bi-chevron-right ms-auto text-muted"></i>
                        </a>
                        @endcan
                        @can('view_settings')
                        <a href="{{ route('dashboard.settings.index') }}" class="btn btn-light rounded-3 text-start d-flex align-items-center gap-3 p-3">
                            <div class="rounded-3 p-2 bg-info bg-opacity-10"><i class="bi bi-gear text-info"></i></div>
                            <div><div class="fw-semibold small">{{ __('dashboard.settings') }}</div><div class="text-muted" style="font-size:11px;">{{ __('dashboard.configure_system') }}</div></div>
                            <i class="bi bi-chevron-right ms-auto text-muted"></i>
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Users --}}
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>{{ __('dashboard.recent_users') }}</h6>
                    @can('view_users')
                    <a href="{{ route('dashboard.users.index') }}" class="btn btn-sm btn-light rounded-pill px-3">{{ __('dashboard.view_all') }}</a>
                    @endcan
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        @forelse($recentUsers as $user)
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--primary-ultra);">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border" style="width:44px;height:44px;object-fit:cover;flex-shrink:0;">
                            <div class="flex-grow-1 min-width-0">
                                <div class="fw-semibold text-truncate">{{ $user->name }}</div>
                                <div class="text-muted small text-truncate">{{ $user->email }}</div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                @foreach($user->roles as $role)
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2" style="font-size:10px;">{{ $role->name }}</span>
                                @endforeach
                                <div class="text-muted mt-1" style="font-size:11px;">{{ $user->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            {{ __('dashboard.no_records') }}
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SYSTEM INFO ===== --}}
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success bg-opacity-10 p-3">
                            <i class="bi bi-cpu text-success fs-3"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold">{{ __('dashboard.system_health') }}</h6>
                    <div class="progress rounded-pill mb-2" style="height:8px;">
                        <div class="progress-bar bg-success" style="width:99%"></div>
                    </div>
                    <div class="text-muted small">99% Uptime</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-shield-fill-check text-primary fs-3"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold">{{ __('dashboard.laravel_version') }}</h6>
                    <div class="fw-bold fs-4 text-primary">{{ app()->version() }}</div>
                    <div class="text-muted small">PHP {{ phpversion() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-info bg-opacity-10 p-3">
                            <i class="bi bi-person-check text-info fs-3"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold">{{ __('dashboard.your_role') }}</h6>
                    <div class="fw-bold fs-5 text-info">{{ auth()->user()->roles->first()?->name ?? 'User' }}</div>
                    <div class="text-muted small">{{ auth()->user()->roles->first()?->permissions->count() ?? 0 }} {{ __('dashboard.permissions') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
