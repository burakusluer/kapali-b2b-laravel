<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kuyumcu B2B')</title>
    <link rel="stylesheet" href="{{ asset('css/mvp.css') }}">
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">K</div>
                <div>
                    <strong>Kuyumcu B2B</strong>
                    <span>Ticaret Platformu</span>
                </div>
            </div>

            <nav class="nav">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">Dashboard</a>
                <a class="{{ request()->routeIs('demands.*') ? 'active' : '' }}"
                    href="{{ route('demands.index') }}">Talepler</a>
                <a class="{{ request()->routeIs('offers.*') ? 'active' : '' }}"
                    href="{{ route('offers.index') }}">Teklifler</a>
                <a class="{{ request()->routeIs('orders.*') ? 'active' : '' }}"
                    href="{{ route('orders.index') }}">Siparişler</a>
                <div class="nav-label">Yönetim</div>
                <a class="{{ request()->routeIs('admin.*') ? 'active' : '' }}"
                    href="{{ route('admin.companies') }}">Firma Onayları</a>
            </nav>

            <div class="sidebar-bottom">
                <div class="company-mini">
                    <div class="avatar">AK</div>
                    <div>
                        <strong>Altın Kuyumculuk</strong>
                        <span>Firma hesabı</span>
                    </div>
                </div>
                <a href="#" class="logout">Çıkış yap</a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div>
                    <div class="eyebrow">B2B TİCARET</div>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="topbar-actions">
                    <button class="icon-btn" title="Bildirimler">●</button>
                    <div class="user-chip">
                        <div class="avatar small">AK</div>
                        <div>
                            <strong>Ömer Varlık</strong>
                            <span>Firma Admini</span>
                        </div>
                    </div>
                </div>
            </header>

            <section class="content">
                @yield('content')
            </section>
        </main>
    </div>
</body>

</html>