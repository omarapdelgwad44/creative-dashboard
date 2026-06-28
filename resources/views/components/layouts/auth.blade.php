@php
    use App\Settings\AppearanceSettings;
    use App\Settings\GeneralSettings;
    use App\Support\ThemeColors;
    use Illuminate\Support\Facades\Storage;

    $appearance = app(AppearanceSettings::class);
    $general = app(GeneralSettings::class);
    $fontFamily = $appearance->font_family ?? 'inter';
    $themeColor = $appearance->theme_color ?? ThemeColors::DEFAULT;
    $siteFavicon = $general->site_favicon;
    $brandName1 = $general->brand_name_1 ?? 'Creative';
    $brandName2 = $general->brand_name_2 ?? 'Dash';
    $brandIcon  = $general->brand_icon ?? 'bi-lightning-charge-fill';
    $authCoverImage = $general->auth_cover_image;
    $defaultAuthCover = 'https://images.unsplash.com/photo-1557804506-669a67965ba0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80';
    $authCoverUrl = $authCoverImage ? Storage::url($authCoverImage) : $defaultAuthCover;

    $googleFonts = [
        'inter'   => 'Inter:wght@300;400;500;600;700;800',
        'cairo'   => 'Cairo:wght@300;400;500;600;700;800',
        'roboto'  => 'Roboto:wght@300;400;500;700',
        'poppins' => 'Poppins:wght@300;400;500;600;700',
        'outfit'  => 'Outfit:wght@300;400;500;600;700;800',
        'nunito'  => 'Nunito:wght@300;400;500;600;700;800',
    ];
    $fontUrl = $googleFonts[$fontFamily] ?? $googleFonts['inter'];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="light" data-color="{{ $themeColor }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $general->site_name ?? 'Creative Dashboard')</title>

    @include('components.favicon', [
        'siteFavicon' => $siteFavicon,
        'brandIcon'   => $brandIcon,
        'themeColor'  => $themeColor,
    ])

    @if(app()->getLocale() == 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    @endif

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="google-font-link" rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ $fontUrl }}&display=swap">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @livewireStyles
    @include('components.theme.styles', ['themeColor' => $themeColor, 'fontFamily' => $fontFamily])
</head>
<body>

    <div class="auth-split-layout">
        <div class="auth-form-side">
            <div class="auth-form-container">
                <div class="auth-brand mb-5">
                    @if($general->site_logo)
                        <img src="{{ Storage::url($general->site_logo) }}" alt="Logo" style="height: 36px; width: auto;">
                    @else
                        <i class="bi {{ $brandIcon }} text-primary fs-3 me-2"></i>
                        <span class="fs-4 fw-bold">{{ $brandName1 }}<strong class="text-primary">{{ $brandName2 }}</strong></span>
                    @endif
                </div>

                {{ $slot }}

            </div>
        </div>

        <div class="auth-image-side" style="background-image: url('{{ $authCoverUrl }}');">
            <div class="auth-image-overlay">
                <div class="auth-image-content">
                    <h1 class="display-4 fw-bold text-white mb-4">Empower Your Business</h1>
                    <p class="lead text-white-50">Manage your store, track your products, and grow your sales with our all-in-one premium dashboard.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @livewireScripts
</body>
</html>
