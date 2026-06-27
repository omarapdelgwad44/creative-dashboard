@php
    use App\Support\ThemeColors;
    $themeColor = $themeColor ?? ThemeColors::DEFAULT;
    $fontFamily = $fontFamily ?? 'inter';
    $activeColor = ThemeColors::resolve($themeColor);
@endphp
<script>
    window.themeColorData = {!! json_encode(ThemeColors::PALETTE) !!};

    window.applyThemeColor = function(colorName) {
        const tc = window.themeColorData[colorName];
        if (!tc) return;

        const css = `:root,
[data-theme="light"],
[data-theme="dark"] {
    --primary:       ${tc.primary};
    --primary-hover: ${tc.hover};
    --primary-dark:  ${tc.hover};
    --primary-end:   ${tc.end};
    --primary-light: ${tc.light};
    --primary-ultra: ${tc.ultra};
    --primary-glow:  ${tc.glow};
    --menu-hover:        ${tc.ultra};
    --menu-active-color: ${tc.primary};
}`;

        const styleNode = document.getElementById('dynamic-theme-css');
        if (styleNode) styleNode.textContent = css;

        if (document.documentElement.getAttribute('data-color') !== colorName) {
            document.documentElement.setAttribute('data-color', colorName);
        }
    };
</script>
<style id="dynamic-theme-css">
    :root,
    [data-theme="light"],
    [data-theme="dark"] {
        --primary:       {{ $activeColor['primary'] }};
        --primary-hover: {{ $activeColor['hover'] }};
        --primary-dark:  {{ $activeColor['hover'] }};
        --primary-end:   {{ $activeColor['end'] }};
        --primary-light: {{ $activeColor['light'] }};
        --primary-ultra: {{ $activeColor['ultra'] }};
        --primary-glow:  {{ $activeColor['glow'] }};
        --menu-hover:        {{ $activeColor['ultra'] }};
        --menu-active-color: {{ $activeColor['primary'] }};
    }
</style>
<style id="dynamic-font-css">
    :root,
    [data-theme="light"],
    [data-theme="dark"] {
        --app-font: '{{ ucfirst($fontFamily) }}', @if($fontFamily === 'cairo') sans-serif @else -apple-system, sans-serif @endif;
    }
    body { font-family: var(--app-font) !important; }
    [dir="rtl"] { font-family: @if($fontFamily === 'inter' || $fontFamily === 'cairo') 'Cairo' @else '{{ ucfirst($fontFamily) }}' @endif, sans-serif !important; }
    [dir="ltr"] { font-family: var(--app-font) !important; }
</style>
