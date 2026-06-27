@php
    use App\Settings\AppearanceSettings;
    use App\Settings\GeneralSettings;
    use App\Support\ThemeColors;
    $appearance = app(AppearanceSettings::class);
    $general = app(GeneralSettings::class);
    $fontFamily = $appearance->font_family ?? 'inter';
    $bgPattern  = $appearance->bg_pattern ?? 'dots';
    $themeColor = $appearance->theme_color ?? ThemeColors::DEFAULT;
    $siteFavicon = $general->site_favicon;
    $brandIcon   = $general->brand_icon ?? 'bi-lightning-charge-fill';

    $googleFonts = [
        'inter'   => 'Inter:wght@300;400;500;600;700;800',
        'cairo'   => 'Cairo:wght@300;400;500;600;700;800',
        'roboto'  => 'Roboto:wght@300;400;500;700',
        'poppins' => 'Poppins:wght@300;400;500;600;700',
        'outfit'  => 'Outfit:wght@300;400;500;600;700;800',
        'nunito'  => 'Nunito:wght@300;400;500;600;700;800',
    ];
    $fontUrl = $googleFonts[$fontFamily] ?? $googleFonts['inter'];
    $canvasColorMap = ThemeColors::canvasPrefixes();
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="light" data-pattern="{{ $bgPattern }}" data-font="{{ $fontFamily }}" data-color="{{ $themeColor }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $general->site_name ?? 'Creative Dashboard')</title>

    @include('components.favicon', [
        'siteFavicon' => $siteFavicon,
        'brandIcon'   => $brandIcon,
        'themeColor'  => $themeColor,
    ])

    <!-- Bootstrap 5 -->
    @if(app()->getLocale() == 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    @endif

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Dynamic Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="google-font-link" rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ $fontUrl }}&display=swap">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @livewireStyles
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    @include('components.theme.styles', ['themeColor' => $themeColor, 'fontFamily' => $fontFamily])
</head>
<body>
    {{-- Animated Background Canvas --}}
    <canvas id="bg-canvas" style="position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:0;opacity:0.8;"></canvas>

    <div class="dashboard-layout" style="position:relative;z-index:1;">

        {{-- Sidebar --}}
        @include('components.layouts.admin_dashboard.partials.sidebar')

        {{-- Main Content --}}
        <main class="main-content">
            @include('components.layouts.admin_dashboard.partials.navbar')
            <div id="app-toolbar"></div>
            <div class="page-wrapper">
                {{ $slot }}
            </div>
            @include('components.layouts.admin_dashboard.partials.footer')
        </main>
    </div>

    @include('components.layouts.admin_dashboard.partials.header')

    {{-- ===== BACKGROUND PATTERN ENGINE ===== --}}
    <script>
    (function() {
        const canvas = document.getElementById('bg-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let pattern = document.documentElement.getAttribute('data-pattern') || 'none';
        let W, H, particles = [], frame;

        function resize() {
            W = canvas.width  = window.innerWidth;
            H = canvas.height = window.innerHeight;
            if (pattern !== 'none') init();
        }

        // ---- Helpers ----
        const canvasColorMap = {!! json_encode($canvasColorMap) !!};

        function getColor() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const colorName = document.documentElement.getAttribute('data-color') || 'indigo';
            const entry = canvasColorMap[colorName] || canvasColorMap['indigo'];
            return isDark ? entry.dark : entry.light;
        }

        // ---- DOTS ----
        function initDots() {
            particles = [];
            for (let i = 0; i < 80; i++) {
                particles.push({
                    x: Math.random() * W, y: Math.random() * H,
                    r: Math.random() * 3 + 1,
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: (Math.random() - 0.5) * 0.4,
                    a: Math.random() * 0.5 + 0.1
                });
            }
        }
        function drawDots() {
            ctx.clearRect(0, 0, W, H);
            const c = getColor();
            particles.forEach(p => {
                p.x += p.vx; p.y += p.vy;
                if (p.x < 0 || p.x > W) p.vx *= -1;
                if (p.y < 0 || p.y > H) p.vy *= -1;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = c + p.a + ')';
                ctx.fill();
            });
            // Connect nearby dots
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx*dx + dy*dy);
                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = c + (0.08 * (1 - dist/120)) + ')';
                        ctx.stroke();
                    }
                }
            }
        }

        // ---- WAVES ----
        let wt = 0;
        function drawWaves() {
            ctx.clearRect(0, 0, W, H);
            const c = getColor();
            wt += 0.008;
            [0.08, 0.05, 0.03].forEach((a, i) => {
                const offset = (i * Math.PI * 2) / 3;
                ctx.beginPath();
                for (let x = 0; x <= W; x += 4) {
                    const y = H/2 + Math.sin(x * 0.008 + wt + offset) * (80 + i * 30)
                              + Math.sin(x * 0.004 + wt * 0.7) * 40;
                    x === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
                }
                ctx.lineTo(W, H); ctx.lineTo(0, H); ctx.closePath();
                ctx.fillStyle = c + a + ')';
                ctx.fill();
            });
        }

        // ---- GRID ----
        let gt = 0;
        function drawGrid() {
            ctx.clearRect(0, 0, W, H);
            const c = getColor();
            gt += 0.003;
            const size = 50;
            ctx.strokeStyle = c + '0.12)';
            ctx.lineWidth = 1;
            for (let x = (gt * 20) % size; x < W; x += size) {
                ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.stroke();
            }
            for (let y = (gt * 15) % size; y < H; y += size) {
                ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke();
            }
            // Glowing intersections
            for (let x = (gt * 20) % size; x < W; x += size) {
                for (let y = (gt * 15) % size; y < H; y += size) {
                    ctx.beginPath();
                    ctx.arc(x, y, 2, 0, Math.PI * 2);
                    ctx.fillStyle = c + '0.3)';
                    ctx.fill();
                }
            }
        }

        // ---- GEOMETRIC ----
        let shapes = [];
        function initGeometric() {
            shapes = [];
            for (let i = 0; i < 12; i++) {
                shapes.push({
                    x: Math.random() * W, y: Math.random() * H,
                    size: Math.random() * 80 + 30,
                    rot: Math.random() * Math.PI * 2,
                    rotV: (Math.random() - 0.5) * 0.005,
                    vx: (Math.random() - 0.5) * 0.3,
                    vy: (Math.random() - 0.5) * 0.3,
                    sides: [3, 4, 6][Math.floor(Math.random() * 3)],
                    a: Math.random() * 0.08 + 0.03
                });
            }
        }
        function drawGeometric() {
            ctx.clearRect(0, 0, W, H);
            const c = getColor();
            shapes.forEach(s => {
                s.x += s.vx; s.y += s.vy; s.rot += s.rotV;
                if (s.x < -100 || s.x > W+100) s.vx *= -1;
                if (s.y < -100 || s.y > H+100) s.vy *= -1;
                ctx.save();
                ctx.translate(s.x, s.y);
                ctx.rotate(s.rot);
                ctx.beginPath();
                for (let i = 0; i < s.sides; i++) {
                    const angle = (i * Math.PI * 2) / s.sides - Math.PI / 2;
                    const px = Math.cos(angle) * s.size;
                    const py = Math.sin(angle) * s.size;
                    i === 0 ? ctx.moveTo(px, py) : ctx.lineTo(px, py);
                }
                ctx.closePath();
                ctx.strokeStyle = c + s.a + ')';
                ctx.lineWidth = 1.5;
                ctx.stroke();
                ctx.restore();
            });
        }

        // ---- PARTICLES ----
        function initParticles() {
            particles = [];
            for (let i = 0; i < 50; i++) {
                particles.push({
                    x: Math.random() * W, y: H + 20,
                    vx: (Math.random() - 0.5) * 0.8,
                    vy: -(Math.random() * 1 + 0.3),
                    r: Math.random() * 4 + 1,
                    a: Math.random() * 0.6 + 0.2,
                    life: 0, maxLife: Math.random() * 300 + 100
                });
            }
        }
        function drawParticles() {
            ctx.clearRect(0, 0, W, H);
            const c = getColor();
            particles.forEach(p => {
                p.x += p.vx; p.y += p.vy; p.life++;
                if (p.life > p.maxLife) {
                    p.x = Math.random() * W; p.y = H + 20;
                    p.life = 0; p.maxLife = Math.random() * 300 + 100;
                    p.vx = (Math.random() - 0.5) * 0.8;
                    p.vy = -(Math.random() * 1 + 0.3);
                }
                const alpha = p.a * (1 - p.life / p.maxLife);
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                const grad = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 3);
                grad.addColorStop(0, c + alpha + ')');
                grad.addColorStop(1, c + '0)');
                ctx.fillStyle = grad;
                ctx.fill();
            });
        }

        function init() {
            cancelAnimationFrame(frame);
            if (pattern === 'none') {
                ctx.clearRect(0, 0, W, H);
                return;
            }
            if (pattern === 'dots')       initDots();
            if (pattern === 'geometric')  initGeometric();
            if (pattern === 'particles')  initParticles();
            animate();
        }

        function animate() {
            if (pattern === 'none') return;
            if (pattern === 'dots')       drawDots();
            else if (pattern === 'waves') drawWaves();
            else if (pattern === 'grid')  drawGrid();
            else if (pattern === 'geometric') drawGeometric();
            else if (pattern === 'particles') drawParticles();
            frame = requestAnimationFrame(animate);
        }

        window.addEventListener('resize', resize);

        // Re-draw when theme or pattern changes
        const observer = new MutationObserver((mutations) => {
            mutations.forEach(m => {
                if (m.attributeName === 'data-pattern') {
                    pattern = document.documentElement.getAttribute('data-pattern');
                    init();
                } else if (m.attributeName === 'data-color') {
                    init();
                } else if (m.attributeName === 'data-theme') {
                    init();
                }
            });
        });
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme', 'data-pattern', 'data-color'] });

        resize();
    })();
    </script>
</body>
</html>
