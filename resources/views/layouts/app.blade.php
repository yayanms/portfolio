<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('portfolio.name') }} — Portfolio</title>
    <meta name="description" content="Portfolio Yayan Mugi Sugiyarto — Fullstack Developer Laravel & CI4" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

    {{-- Navigation --}}
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#hero" class="nav-logo">
                <span class="logo-bracket">&lt;</span>YMS<span class="logo-bracket">/&gt;</span>
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="#about" class="nav-link">Tentang</a></li>
                <li><a href="#skills" class="nav-link">Keahlian</a></li>
                <li><a href="#experience" class="nav-link">Pengalaman</a></li>
                <li><a href="#projects" class="nav-link">Proyek</a></li>
                <li><a href="#contact" class="nav-link">Kontak</a></li>
            </ul>
            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <p>Dibuat dengan <span class="heart">♥</span> menggunakan <strong>Laravel</strong> oleh Yayan Mugi Sugiyarto</p>
            <p class="footer-sub">© {{ date('Y') }} — All rights reserved</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
