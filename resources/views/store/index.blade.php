@extends('layouts.store')

@section('title', ($settings['site_name'] ?? 'Min House') . ' — ' . ($settings['site_tagline'] ?? 'Chuyên Sỉ Thời Trang Thiết Kế'))

@section('content')
    @php
        $heroImage = $settings['hero_image'] ?? 'images/fashion/hero-lookbook.jpg';
        $heroSrc = str_starts_with($heroImage, 'http') ? $heroImage : asset(ltrim($heroImage, '/'));
        $zaloHref = $zaloUrl ?? \App\Http\Controllers\StoreController::resolveZaloUrl($settings ?? []);
        $siteName = $settings['site_name'] ?? 'Min House';
        $heroMetrics = is_array($settings['hero_metrics'] ?? null) ? $settings['hero_metrics'] : [];
        $b2bSteps = is_array($settings['b2b_steps'] ?? null) ? $settings['b2b_steps'] : [];
    @endphp

    @if (!$activeCategory && $search === '')
        <!-- 1. Full-Bleed Editorial Lookbook Banner (preserved layout) -->
        <section class="ws-hero-wrap" aria-label="Bộ sưu tập sỉ nổi bật">
            <a href="#catalog" class="d-block">
                <img src="{{ $heroSrc }}" alt="{{ $settings['hero_title'] ?? 'Bộ sưu tập sỉ thời trang thiết kế' }}" class="ws-hero-img">
            </a>
        </section>

        <!-- Wholesale Highlights Strip (CMS-editable metrics) -->
        <section class="ws-policy-strip py-3 mb-5">
            <div class="container">
                <div class="row g-2 align-items-center text-center">
                    <div class="col-12 col-lg-5 text-lg-start">
                        <span class="fw-semibold">{{ $settings['hero_title'] ?? 'Thời trang thiết kế giá sỉ cho shop & đại lý' }}</span>
                    </div>
                    @foreach ($heroMetrics as $metric)
                        <div class="col-4 col-lg">
                            <strong>{{ $metric['title'] ?? '' }}</strong>
                            <span class="text-secondary d-none d-sm-inline">· {{ $metric['subtitle'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 2. Category Strip (preserved 4-col tall fashion photos) -->
        <section class="container mb-5" aria-labelledby="catStripHeading">
            <div class="ws-section-head">
                <div>
                    <div class="ws-eyebrow">{{ $settings['cat_eyebrow'] ?? 'Phân loại dòng hàng' }}</div>
                    <h2 id="catStripHeading" class="ws-section-title">{{ $settings['cat_heading'] ?? 'Danh mục chuyên sỉ' }}</h2>
                </div>
                <a href="#catalog" class="small fw-semibold text-decoration-none" style="color: var(--ws-brand);">Xem tất cả &rarr;</a>
            </div>
            <div class="row row-cols-2 row-cols-lg-4 g-4">
                @foreach ($categories as $cat)
                    @php
                        $catImg = $cat->products->first()?->imageUrl() ?? asset('images/placeholder.svg');
                    @endphp
                    <div class="col">
                        <a href="{{ route('home', ['category' => $cat->slug]) }}#catalog" class="ws-cat-card">
                            <div class="ws-cat-thumb">
                                <img src="{{ $catImg }}" alt="{{ $cat->name }}" loading="lazy">
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="ws-cat-label">{{ $cat->name }}</span>
                                <span class="small text-secondary">{{ $cat->products_count }} mẫu</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 3. Best Sellers Wholesale (preserved 4-col borderless 2:3 cards, tweaked TOP tag) -->
        @if ($bestSellers->isNotEmpty())
            <section class="container mb-5" aria-labelledby="bestSellerHeading">
                <div class="ws-section-head">
                    <div>
                        <div class="ws-eyebrow">{{ $settings['hero_eyebrow'] ?? 'Showroom Chuyên Sỉ · B2B' }}</div>
                        <h2 id="bestSellerHeading" class="ws-section-title">Mẫu Sỉ Bán Chạy Nhất</h2>
                    </div>
                    <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--ws-brand);">
                        <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                        <span>{{ $settings['hero_cta_zalo'] ?? 'Nhắn Zalo lấy sỉ' }}</span>
                    </a>
                </div>

                <div class="row row-cols-2 row-cols-lg-4 g-4">
                    @foreach ($bestSellers as $idx => $item)
                        <div class="col">
                            <article class="ws-product-card h-100 d-flex flex-column">
                                <a href="{{ route('products.show', $item->slug) }}" class="ws-portrait-wrap mb-2">
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" loading="lazy">
                                    <span class="ws-top-tag">TOP 0{{ $idx + 1 }}</span>
                                    <span class="ws-moq-tag">Sỉ từ {{ $item->minimumOrderQty() }} cái</span>
                                </a>
                                <h3 class="ws-product-title">
                                    <a href="{{ route('products.show', $item->slug) }}">{{ $item->name }}</a>
                                </h3>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mt-auto">
                                    <div>
                                        <span class="ws-price-accent">{{ \App\Models\Product::formatVnd($item->lowestWholesalePrice()) }}</span>
                                        <span class="small text-secondary">– {{ \App\Models\Product::formatVnd($item->price) }}</span>
                                    </div>
                                    <span class="ws-soft-pill">Kho {{ $item->stock }}</span>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @else
        <div class="ws-breadcrumb-bar mb-4">
            <div class="container d-flex justify-content-between align-items-center">
                <nav aria-label="Đường dẫn">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-secondary">Trang chủ</a></li>
                        @if ($activeCategory)
                            <li class="breadcrumb-item active fw-semibold" style="color: var(--ws-brand);" aria-current="page">{{ $activeCategory->name }}</li>
                        @else
                            <li class="breadcrumb-item active fw-semibold" style="color: var(--ws-brand);" aria-current="page">Tìm kiếm: "{{ $search }}"</li>
                        @endif
                    </ol>
                </nav>
                <a href="{{ route('home') }}" class="small text-decoration-underline">Xem toàn bộ danh mục sỉ</a>
            </div>
        </div>
    @endif

    <!-- 4. Full Wholesale Catalog with Minimal Top Filter Tabs & Borderless 2:3 Cards -->
    <section class="container mb-5" id="catalog" aria-labelledby="catalogHeading">
        <div class="ws-section-head mb-3">
            <div>
                <div class="ws-eyebrow">{{ $settings['catalog_eyebrow'] ?? 'Catalogue sẵn kho' }}</div>
                <h2 id="catalogHeading" class="ws-section-title">
                    @if ($activeCategory)
                        {{ $activeCategory->name }}
                    @elseif ($search !== '')
                        Kết quả cho "{{ $search }}"
                    @else
                        {{ $settings['catalog_heading'] ?? 'Bảng mẫu sỉ mới nhất' }}
                    @endif
                </h2>
            </div>

            <form method="GET" action="{{ route('home') }}" class="d-flex align-items-center gap-2">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                @endif
                @if ($search !== '')
                    <input type="hidden" name="q" value="{{ $search }}">
                @endif
                <label for="sortSelect" class="small text-secondary text-nowrap">Sắp xếp:</label>
                <select id="sortSelect" name="sort" class="form-select form-select-sm rounded-0" onchange="this.form.submit()">
                    <option value="featured" @selected($sort === 'featured')>Nổi bật</option>
                    <option value="newest" @selected($sort === 'newest')>Mẫu mới nhất</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Giá sỉ thấp đến cao</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Giá sỉ cao đến thấp</option>
                </select>
                <noscript><button type="submit" class="btn btn-dark btn-sm rounded-0">Áp dụng</button></noscript>
            </form>
        </div>

        <div class="ws-filter-bar" role="navigation" aria-label="Lọc danh mục sỉ">
            <a href="{{ route('home') }}#catalog" class="ws-filter-tab {{ !$activeCategory ? 'active' : '' }}">
                Tất cả ({{ $products->total() }})
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->slug]) }}#catalog" class="ws-filter-tab {{ $activeCategory && $activeCategory->id === $cat->id ? 'active' : '' }}">
                    {{ $cat->name }} ({{ $cat->products_count }})
                </a>
            @endforeach
        </div>

        @if ($products->isEmpty())
            <div class="border p-5 text-center mb-4">
                <p class="mb-2 fw-semibold">Không tìm thấy mẫu sản phẩm sỉ phù hợp.</p>
                <p class="small text-secondary mb-3">Thử tìm bằng mã SKU khác hoặc nhắn Zalo để nhận bảng mẫu đầy đủ.</p>
                <a href="{{ route('home') }}" class="ws-btn-brand">Xem tất cả mẫu sỉ</a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4">
                @foreach ($products as $product)
                    <div class="col">
                        <article class="ws-product-card h-100 d-flex flex-column">
                            <a href="{{ route('products.show', $product->slug) }}" class="ws-portrait-wrap mb-2">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                                <span class="ws-moq-tag">Từ {{ $product->minimumOrderQty() }} cái</span>
                            </a>

                            <div class="small text-secondary mb-1">{{ $product->sku }} &middot; {{ $product->size_range ?? 'S / M / L / XL' }}</div>
                            <h3 class="ws-product-title">
                                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>

                            <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-1 mb-2">
                                <span class="ws-price-accent">{{ \App\Models\Product::formatVnd($product->price) }}<span class="fw-normal small">/c</span></span>
                                @if ($product->lowestWholesalePrice() < $product->price)
                                    <span class="ws-soft-pill">Đại lý {{ \App\Models\Product::formatVnd($product->lowestWholesalePrice()) }}</span>
                                @endif
                            </div>

                            <div class="mt-auto pt-1">
                                <a href="{{ $zaloHref }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="ws-quick-zalo js-zalo-card"
                                   data-site="{{ $siteName }}"
                                   data-sku="{{ $product->sku }}"
                                   data-name="{{ $product->name }}"
                                   data-moq="{{ $product->minimumOrderQty() }}"
                                   data-price="{{ \App\Models\Product::formatVnd($product->price) }}">
                                    <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                                    <span>{{ $settings['card_zalo_label'] ?? 'Nhắn Zalo lấy sỉ' }}</span>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="d-flex justify-content-center mb-4">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </section>

    <!-- 5. Soft Stone Editorial Band with 3 CMS-Editable Wholesale Steps -->
    <section class="ws-manifesto" aria-label="Quy trình nhập sỉ">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <div class="ws-eyebrow">{{ $settings['manifesto_title'] ?? 'PURE WHOLESALE • DIRECT TO ZALO' }}</div>
                    <h2 class="ws-manifesto-title">{{ $settings['b2b_heading'] ?? 'Quy trình nhập sỉ nhanh gọn cho shop & đại lý' }}</h2>
                    <p class="ws-manifesto-sub mb-4">{{ $settings['manifesto_subtitle'] ?? '' }}</p>
                    <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="ws-btn-brand gap-2">
                        <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                        <span>{{ $settings['b2b_cta_label'] ?? 'Nhắn Zalo nhận bảng giá sỉ' }}</span>
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach ($b2bSteps as $step)
                            <div class="col-md-4">
                                <div class="bg-white border p-3 h-100">
                                    <div class="ws-serif fs-4 fw-bold mb-1" style="color: var(--ws-accent);">{{ $step['num'] ?? '' }}</div>
                                    <div class="fw-semibold small mb-1">{{ $step['title'] ?? '' }}</div>
                                    <p class="small text-secondary mb-0">{{ $step['desc'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
