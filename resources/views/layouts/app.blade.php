<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AnalitikUTS - Dashboard Analisis Penjualan Profesional">
    <title>AnalitikUTS — Sales Analytics</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<!-- ═══════ NAVBAR ═══════ -->
<nav class="navbar">
    <div class="navbar-inner">
        <div class="nav-left">
            <a href="{{ route('dashboard') }}" class="nav-brand">
                <div class="brand-mark"><i class="fas fa-bolt"></i></div>
                <span>AnalitikUTS</span>
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="{{ route('dashboard') }}" class="active" id="link-dashboard"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="#detail-data" onclick="event.preventDefault();document.getElementById('detail-data')?.scrollIntoView({behavior:'smooth'})" id="link-data"><i class="fas fa-table"></i> Data</a></li>
                <li class="nav-export-item">
                    <div class="export-dropdown">
                        <a class="nav-link-dropdown" id="link-export">
                            <i class="fas fa-download"></i> Export <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="export-menu">
                            <a href="{{ route('export.excel') }}" class="excel-opt" id="btn-excel">
                                <i class="fas fa-file-excel"></i>
                                <span>Export ke Excel</span>
                            </a>
                            <a href="{{ route('export.pdf') }}" class="pdf-opt" id="btn-pdf">
                                <i class="fas fa-file-pdf"></i>
                                <span>Export ke PDF</span>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        <div class="nav-right">
            <button class="theme-toggle" id="themeToggle" title="Ganti Tema">
                <i class="fas fa-moon"></i>
            </button>
            <div class="nav-avatar" title="Dimas Pratama">DP</div>
            <button class="mobile-menu-btn" onclick="document.getElementById('navLinks').classList.toggle('open')" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</nav>

<!-- ═══════ MAIN CONTENT ═══════ -->
<div class="page-wrapper">
    @if(session('success'))
    <div class="toast-notification" id="toastEl">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
        <button class="toast-x" onclick="this.parentElement.remove()"><i class="fas fa-xmark"></i></button>
    </div>
    @endif

    @yield('content')
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script>
    const t = document.getElementById('toastEl');
    if(t) setTimeout(()=>t.remove(), 5200);

    // --- DARK MODE LOGIC ---
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    const themeIcon = themeToggle.querySelector('i');

    const updateThemeIcon = (isDark) => {
        themeIcon.className = isDark ? 'fas fa-moon' : 'fas fa-sun';
    };

    // Load saved theme
    const savedTheme = localStorage.getItem('theme') || 'dark';
    html.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme === 'dark');

    themeToggle.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme === 'dark');

        // Event for charts to update
        window.dispatchEvent(new Event('theme-changed'));
    });
</script>
@stack('scripts')
</body>
</html>