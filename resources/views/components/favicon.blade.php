@php
    use App\Support\BrandFavicon;
    $faviconHref = BrandFavicon::resolve(
        $siteFavicon ?? null,
        $brandIcon ?? 'bi-lightning-charge-fill',
        $themeColor ?? null
    );
    $faviconType = ($siteFavicon ?? null) ? null : 'image/svg+xml';
@endphp
<link rel="icon" href="{{ $faviconHref }}"@if($faviconType) type="{{ $faviconType }}"@endif>
