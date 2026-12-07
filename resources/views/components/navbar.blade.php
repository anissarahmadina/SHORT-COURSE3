<header class="nav-wrap">
    <nav class="nav">
        <a href="{{ route('home') }}" class="nav-brand">
            <img src="{{ asset('assets/images/logo-palcomtech.png') }}" alt="Logo" onerror="this.style.display='none'">
            <span>LKP <b>PalComTech</b></span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Menu">&#9776;</button>

        <div class="nav-menu" id="navMenu">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('home') }}#kategori">Kategori</a>
            <a href="{{ route('materials.index') }}" class="{{ request()->routeIs('materials.*') ? 'active' : '' }}">Materi</a>
            <a href="{{ route('admin.login') }}" class="nav-cta">Masuk Admin</a>
        </div>
    </nav>
</header>