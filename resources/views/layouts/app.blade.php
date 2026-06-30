<!DOCTYPE html>
<html lang="en" id="html-root" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tournament') · Scoreboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        /* Dark theme (default) */
        .dark { --bg: #0E1116; --panel: #161B22; --border: #262C36; --text: #E9E6DD; --muted: rgba(233,230,221,0.4); }
        /* Light theme */
        .light { --bg: #F5F4F0; --panel: #FFFFFF; --border: #E0DDD6; --text: #1A1A18; --muted: rgba(26,26,24,0.45); }
        body { background: var(--bg); color: var(--text); }
        .c-panel { background: var(--panel); border-color: var(--border); }
        .c-border { border-color: var(--border); }
        .c-muted { color: var(--muted); }
        .c-text { color: var(--text); }
        .divide-theme > * + * { border-top: 1px solid var(--border); }
    </style>
</head>
<body class="font-sans antialiased min-h-screen transition-colors duration-200">

    <header class="border-b c-border sticky top-0 z-10 backdrop-blur-sm" style="background: color-mix(in srgb, var(--bg) 90%, transparent)">
    <div class="max-w-6xl mx-auto px-6 py-4">

        @php
            $navLinks = [
                'dashboard'              => 'Dashboard',
                'tournament.leaderboard' => 'Leaderboard',
                'tournament.winners'     => 'Winners',
                'teams.index'            => 'Teams',
                'participants.index'     => 'Participants',
                'events.index'           => 'Events',
                'scores.index'           => 'Scores',
            ];
        @endphp

        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">

            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" style="display:flex; align-items:baseline; gap:8px; text-decoration:none;">
                <span class="font-mono text-gold" style="font-size:18px; font-weight:700; letter-spacing:-0.5px;">SCR/BD</span>
                <span class="c-muted" style="font-size:12px;">tournament</span>
            </a>

            {{-- Nav links --}}
            <nav id="main-nav" style="display:flex; align-items:center; gap:4px; flex-wrap:wrap;">
                @foreach ($navLinks as $routeName => $label)
                    @php $isActive = request()->routeIs($routeName); @endphp
                    <a href="{{ route($routeName) }}"
                       style="padding:6px 12px; border-radius:6px; font-size:14px; font-weight:500; text-decoration:none; transition:all 0.15s;
                              {{ $isActive ? 'background:rgba(242,193,78,0.15); color:#F2C14E;' : 'color:var(--muted);' }}"
                       onmouseover="{{ $isActive ? '' : "this.style.color='var(--text)'" }}"
                       onmouseout="{{ $isActive ? '' : "this.style.color='var(--muted)'" }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            {{-- Right side --}}
            <div style="display:flex; align-items:center; gap:8px;">
                {{-- Theme toggle --}}
                <button onclick="toggleTheme()"
                    style="padding:6px 12px; border-radius:6px; border:1px solid var(--border);
                           color:var(--muted); font-size:13px; font-family:monospace; cursor:pointer;
                           background:transparent; transition:all 0.15s;"
                    onmouseover="this.style.color='var(--text)'"
                    onmouseout="this.style.color='var(--muted)'">
                    <span id="theme-label">☀ Light</span>
                </button>

                {{-- Hamburger (mobile) --}}
                <button onclick="toggleMenu()" id="hamburger-btn"
                    style="display:none; padding:6px; border-radius:6px; background:transparent;
                           border:none; color:var(--muted); cursor:pointer;">
                    <svg id="icon-open" xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;display:none;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile nav --}}
        <nav id="mobile-menu" style="display:none; flex-direction:column; gap:4px; margin-top:12px; padding-bottom:8px;">
            @foreach ($navLinks as $routeName => $label)
                @php $isActive = request()->routeIs($routeName); @endphp
                <a href="{{ route($routeName) }}"
                   style="display:block; padding:8px 12px; border-radius:6px; font-size:14px; font-weight:500; text-decoration:none;
                          {{ $isActive ? 'background:rgba(242,193,78,0.15); color:#F2C14E;' : 'color:var(--muted);' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

    </div>
</header>

    <main class="max-w-6xl mx-auto px-6 py-10">
        @if (session('status'))
            <div class="mb-8 border border-teal/40 bg-teal/10 text-teal-200 px-4 py-3 rounded-md text-sm font-medium">
                ✓ {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t c-border mt-16">
        <div class="max-w-6xl mx-auto px-6 py-6 c-muted text-xs font-mono">
    {{ \App\Models\Event::count() }} EVENTS ·
    {{ \App\Models\Team::count() }} TEAMS ·
    {{ \App\Models\Participant::count() }} PARTICIPANTS ·
    BTEC UNIT 4
</div>
    </footer>

    <script>// Theme toggle
function toggleTheme() {
    const html = document.getElementById('html-root');
    const label = document.getElementById('theme-label');
    const isDark = html.classList.contains('dark');
    html.classList.toggle('dark', !isDark);
    html.classList.toggle('light', isDark);
    label.textContent = isDark ? '☾ Dark' : '☀ Light';
    localStorage.setItem('theme', isDark ? 'light' : 'dark');
}

// Remember theme on page load
const saved = localStorage.getItem('theme') || 'dark';
const html = document.getElementById('html-root');
html.classList.remove('dark', 'light');
html.classList.add(saved);
document.getElementById('theme-label').textContent = saved === 'dark' ? '☀ Light' : '☾ Dark';

// Responsive nav
function handleResize() {
    const nav = document.getElementById('main-nav');
    const hamburger = document.getElementById('hamburger-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (window.innerWidth < 768) {
        nav.style.display = 'none';
        hamburger.style.display = 'block';
    } else {
        nav.style.display = 'flex';
        hamburger.style.display = 'none';
        mobileMenu.style.display = 'none';
        document.getElementById('icon-open').style.display = 'block';
        document.getElementById('icon-close').style.display = 'none';
    }
}

function toggleMenu() {
    const menu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');
    const isHidden = menu.style.display === 'none' || menu.style.display === '';
    menu.style.display = isHidden ? 'flex' : 'none';
    menu.style.flexDirection = 'column';
    iconOpen.style.display = isHidden ? 'none' : 'block';
    iconClose.style.display = isHidden ? 'block' : 'none';
}

// Run on load and resize
handleResize();
window.addEventListener('resize', handleResize);
    </script>

</body>
</html>