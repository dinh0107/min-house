<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['site_name'] ?? 'Min House') . ' — ' . ($settings['site_tagline'] ?? 'Chuyên Sỉ Thời Trang'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/store.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    @php
        $zaloDisplay = $settings['zalo_phone'] ?? '0901 234 567';
        $telDigits = preg_replace('/\D+/', '', (string) $zaloDisplay) ?: '0901234567';
        $zaloHref = $zaloUrl ?? \App\Http\Controllers\StoreController::resolveZaloUrl($settings ?? []);
        $footerPolicyLines = \App\Models\Setting::splitLines((string) ($settings['footer_policy_lines'] ?? ''));
    @endphp

    <div class="ws-topbar py-2 text-center px-3">
        {{ $settings['announce_text'] ?? 'Chuyên bán sỉ (B2B) — Không bán lẻ · Tối thiểu từ 5 cái/mẫu' }} &middot; ZALO {{ $zaloDisplay }}
    </div>

    <header class="ws-header sticky-top">
        <div class="container py-2 py-lg-3">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <!-- Left: Mobile toggle + Serif Wordmark -->
                <div class="d-flex align-items-center gap-2">
                    <a href="#wsMobileNav" role="button" class="nh-nav-toggle d-lg-none" data-bs-toggle="collapse" aria-controls="wsMobileNav" aria-expanded="false" aria-label="Mở trình đơn">
                        <i class="bi bi-list fs-5"></i>
                    </a>
                    <a class="ws-wordmark" href="{{ route('home') }}">
                        {{ $settings['site_name'] ?? 'Min House' }}
                        @if (!empty($settings['brand_badge']))
                            <span class="ws-wordmark-sub">{{ $settings['brand_badge'] }}</span>
                        @endif
                    </a>
                </div>

                <!-- Center: Preserved 2-tier editorial header -->
                <div class="d-none d-lg-flex flex-column align-items-center flex-grow-1 px-3">
                    <div class="d-flex align-items-center justify-content-center gap-4 ws-utility-row mb-2 w-100">
                        <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="text-decoration-none text-nowrap d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                            <span>ZALO SỈ: <strong>{{ $zaloDisplay }}</strong></span>
                        </a>
                        <a href="#chinh-sach-si" class="text-decoration-none text-nowrap">
                            <i class="bi bi-shield-check me-1"></i>{{ mb_strtoupper((string) ($settings['footer_policy_heading'] ?? 'CHÍNH SÁCH BÁN SỈ')) }}
                        </a>
                        <form class="d-flex align-items-center ws-search-pill flex-grow-1" style="max-width: 300px;" method="GET" action="{{ route('home') }}" role="search">
                            <label for="desktopSearch" class="visually-hidden">Tìm mã sản phẩm sỉ</label>
                            <input id="desktopSearch" type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Tìm mã mẫu, tên sản phẩm sỉ...">
                            <button type="submit" class="btn btn-sm border-0 p-1 px-2 text-dark" aria-label="Tìm kiếm">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>
                    </div>

                    <nav class="d-flex align-items-center justify-content-center flex-wrap gap-1" aria-label="Danh mục sỉ">
                        <a href="{{ route('home') }}" class="ws-nav-link {{ request()->routeIs('home') && !request('category') ? 'active' : '' }}">Trang chủ</a>
                        @foreach (($categories ?? []) as $navCat)
                            <a href="{{ route('home', ['category' => $navCat->slug]) }}#catalog"
                               class="ws-nav-link {{ request('category') === $navCat->slug ? 'active' : '' }}">
                                {{ $navCat->name }}
                            </a>
                        @endforeach
                        <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="ws-nav-link ws-nav-highlight">{{ $settings['hero_cta_zalo'] ?? 'Nhắn Zalo lấy sỉ' }}</a>
                    </nav>
                </div>

                <!-- Right: Direct Zalo Sỉ CTA (desktop only; mobile uses floating button) -->
                <div class="d-none d-lg-flex align-items-center">
                    <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="ws-zalo-header-btn">
                        <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                        <span>Zalo Sỉ</span>
                    </a>
                </div>
            </div>

            <!-- Mobile Collapse Nav + Search -->
            <div class="collapse d-lg-none pt-3 mt-2 border-top" id="wsMobileNav">
                <form class="d-flex align-items-center ws-search-pill mb-3" method="GET" action="{{ route('home') }}" role="search">
                    <label for="mobileSearch" class="visually-hidden">Tìm mã sản phẩm</label>
                    <input id="mobileSearch" type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Tìm mã mẫu, tên sản phẩm sỉ...">
                    <button type="submit" class="btn btn-sm border-0 p-1 px-2 text-dark" aria-label="Tìm kiếm">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <nav class="d-flex flex-column gap-1" aria-label="Menu di động">
                    <a href="{{ route('home') }}" class="ws-nav-link px-0">Trang chủ</a>
                    @foreach (($categories ?? []) as $navCat)
                        <a href="{{ route('home', ['category' => $navCat->slug]) }}#catalog" class="ws-nav-link px-0">{{ $navCat->name }}</a>
                    @endforeach
                    <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="ws-nav-link ws-nav-highlight px-0">{{ $settings['hero_cta_zalo'] ?? 'Nhắn Zalo lấy sỉ' }} ({{ $zaloDisplay }})</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Full-Width Dark Charcoal Footer (3 clean columns, CMS-editable) -->
    <footer class="ws-footer pt-5 pb-4 mt-5" id="chinh-sach-si">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-5">
                    <div class="ws-serif fs-3 text-white text-uppercase mb-2" style="letter-spacing: 0.12em;">{{ $settings['site_name'] ?? 'Min House' }}</div>
                    <p class="small mb-2">{{ $settings['site_tagline'] ?? '' }}</p>
                    <p class="small mb-3">{{ $settings['footer_about'] ?? '' }}</p>
                    <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="ws-zalo-footer-btn">
                        <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                        <span>{{ $settings['card_zalo_label'] ?? 'Nhắn Zalo lấy sỉ' }}: {{ $zaloDisplay }}</span>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <h2 class="ws-footer-heading">{{ $settings['footer_cat_heading'] ?? 'Danh mục sỉ' }}</h2>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        @foreach (($categories ?? []) as $footCat)
                            <li><a href="{{ route('home', ['category' => $footCat->slug]) }}#catalog">{{ $footCat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <h2 class="ws-footer-heading">{{ $settings['footer_policy_heading'] ?? 'Chính sách lấy sỉ' }}</h2>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        @foreach ($footerPolicyLines as $line)
                            <li>{{ $line }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="text-center small text-secondary pt-3">
                {{ $settings['footer_copyright'] ?? '© ' . date('Y') . ' ' . ($settings['site_name'] ?? 'Min House') }}
            </div>
        </div>
    </footer>

    <!-- Floating Icon-Only Quick CTAs: Hotline + Zalo -->
    <div class="ws-float-stack" aria-label="Liên hệ nhanh">
        <a href="tel:{{ $telDigits }}" class="ws-float-hotline" title="Gọi Hotline {{ $zaloDisplay }}" aria-label="Gọi Hotline {{ $zaloDisplay }}">
            <i class="bi bi-telephone-fill"></i>
        </a>
        <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="ws-float-zalo" title="Nhắn Zalo {{ $zaloDisplay }}" aria-label="Nhắn Zalo {{ $zaloDisplay }}">
            <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-float-zalo-img">
        </a>
    </div>

    <div id="shopToastWrap" class="ws-toast-wrap" aria-live="polite"></div>

    <script>
        window.VISITOR_LOCATION_URL = @json(route('visitor.location', [], false));
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/store.js') }}"></script>
</body>
</html>
