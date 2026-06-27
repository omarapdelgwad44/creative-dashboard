<header class="top-header">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-icon btn-sm d-lg-none" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button>
        <h5 class="mb-0 fw-bold">@yield('page_title', __('dashboard.dashboard'))</h5>
    </div>
    <div class="d-flex align-items-center gap-2">
        <!-- Theme Toggle -->
        <button class="btn btn-icon btn-sm rounded-circle" id="themeToggleBtn" title="{{ __('dashboard.toggle_theme') }}" onclick="toggleTheme()">
            <i class="bi bi-sun-fill fs-5" id="themeIcon"></i>
        </button>

        <!-- Language Switcher -->
        <div class="dropdown">
            <button class="btn btn-sm btn-light border-0 rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-translate me-1"></i>
                {{ app()->getLocale() == 'ar' ? 'ع' : 'EN' }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 mt-2">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <li>
                        <a class="dropdown-item py-2 {{ app()->getLocale() == $localeCode ? 'active' : '' }}"
                           rel="alternate" hreflang="{{ $localeCode }}"
                           href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                            {{ $properties['native'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- User Dropdown -->
        <div class="dropdown">
            <button class="btn p-0 border-0 rounded-pill d-flex align-items-center gap-2 ps-2" type="button" data-bs-toggle="dropdown">
                <div class="d-none d-md-block text-end">
                    <div class="fw-semibold small lh-1">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size:11px;">
                        {{ auth()->user()->roles->first()?->name ?? 'User' }}
                    </div>
                </div>
                <img src="{{ auth()->user()->avatar_url }}" alt="avatar" class="rounded-circle border" style="width:38px;height:38px;object-fit:cover;">
            </button>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 mt-2 p-2" style="min-width:200px;">
                <li>
                    <a class="dropdown-item rounded-3 py-2" href="{{ route('dashboard.profile') }}">
                        <i class="bi bi-person-circle me-2 text-primary"></i>{{ __('dashboard.my_profile') }}
                    </a>
                </li>
                <li>
                    <a class="dropdown-item rounded-3 py-2" href="{{ route('dashboard.settings.index') }}">
                        <i class="bi bi-gear me-2 text-muted"></i>{{ __('dashboard.settings') }}
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item rounded-3 py-2 text-danger" href="#"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>{{ __('dashboard.logout') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>
