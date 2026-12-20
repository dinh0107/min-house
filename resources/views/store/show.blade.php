@extends('layouts.store')

@section('title', $product->name . ' — Giá Sỉ ' . ($settings['site_name'] ?? 'Min House'))

@section('content')
    @php
        $tiers = $product->pricingTiers();
        $moq = $product->minimumOrderQty();
        $zaloHref = $zaloUrl ?? \App\Http\Controllers\StoreController::resolveZaloUrl($settings ?? []);
        $zaloDisplay = $settings['zalo_phone'] ?? '0901 234 567';
        $siteName = $settings['site_name'] ?? 'Min House';
        $pdpPolicyLines = \App\Models\Setting::splitLines((string) ($settings['pdp_policy_lines'] ?? ''));
        $sizeChart = is_array($settings['size_chart'] ?? null) ? $settings['size_chart'] : [];
        $defaultSizeRange = trim((string) ($product->size_range ?: 'S / M / L / XL'));
        $parsedSizes = array_values(array_filter(array_map('trim', preg_split('/[\/,]+/', $defaultSizeRange) ?: [])));
        $sizeOptions = count($parsedSizes) > 1
            ? array_merge(['Đủ các size'], $parsedSizes)
            : ($parsedSizes !== [] ? $parsedSizes : ['Freesize']);
    @endphp

    <div class="ws-breadcrumb-bar mb-4">
        <div class="container">
            <nav aria-label="Đường dẫn">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-secondary">Trang chủ</a></li>
                    @if ($product->category)
                        <li class="breadcrumb-item">
                            <a href="{{ route('home', ['category' => $product->category->slug]) }}#catalog" class="text-decoration-none text-secondary">{{ $product->category->name }}</a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active fw-semibold" style="color: var(--ws-brand);" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container">
        <!-- Preserved 3-Column Fashion Detail Layout -->
        <div class="row g-4 mb-5 align-items-start">
            <!-- Col 1: Clean 2:3 Portrait Photo -->
            <div class="col-lg-4">
                <div class="ws-portrait-wrap">
                    <img id="pdpMainImage" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                </div>
            </div>

            <!-- Col 2: Wholesale Specification & Direct Zalo Box -->
            <div class="col-lg-5">
                <h1 class="ws-serif h3 fw-semibold mb-1">{{ $product->name }}</h1>

                <div class="small text-secondary mb-1">Mã: <strong class="text-dark">{{ $product->sku }}</strong></div>
                <div class="small text-secondary mb-3">
                    <span>Thương hiệu: <strong class="text-dark">{{ $siteName }}</strong></span>
                    <span class="mx-2">|</span>
                    <span>Tình trạng:
                        @if ($product->stock >= $moq)
                            <strong class="text-dark">Sẵn kho sỉ ({{ $product->stock }} cái)</strong>
                        @else
                            <strong class="text-danger">Nhận đặt may sỉ</strong>
                        @endif
                    </span>
                </div>

                <div class="d-flex flex-wrap align-items-baseline gap-2 pb-3 mb-3 border-bottom">
                    <span class="fs-3 fw-bold ws-price-accent" id="detailLiveUnitPrice">{{ \App\Models\Product::formatVnd($product->price) }}</span>
                    <span class="small text-secondary">/ cái (giá sỉ)</span>
                    @if ($product->compare_price && $product->compare_price > $product->price)
                        <span class="small text-secondary ms-auto">Giá lẻ gợi ý: {{ \App\Models\Product::formatVnd($product->compare_price) }}</span>
                    @endif
                </div>

                @if ($product->short_description)
                    <p class="small text-secondary mb-3">{{ $product->short_description }}</p>
                @endif

                @if (count($tiers) > 1)
                    <div class="mb-3">
                        <div class="small fw-semibold mb-2">
                            Bảng giá sỉ theo số lượng <span class="text-secondary fw-normal">(bấm để ước tính nhanh)</span>:
                        </div>
                        <div class="ws-tier-grid" style="grid-template-columns: repeat({{ min(count($tiers), 4) }}, 1fr);">
                            @foreach ($tiers as $index => $tier)
                                <a href="javascript:void(0)" role="button" class="ws-tier-box text-decoration-none {{ $index === 0 ? 'active' : '' }} js-detail-qty-set" data-qty="{{ $tier['min_qty'] }}">
                                    <div class="ws-tier-qty">{{ $tier['label'] }}</div>
                                    <div class="ws-tier-price">{{ \App\Models\Product::formatVnd($tier['price']) }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mb-4">
                    <div class="small mb-2">
                        Kích thước: <strong id="selectedSizeLabel">{{ $defaultSizeRange }}</strong>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-1">
                        @foreach ($sizeOptions as $idx => $sz)
                            <a href="javascript:void(0)" role="button"
                               class="ws-size-pill text-decoration-none js-select-size {{ $idx === 0 ? 'active' : '' }}"
                               data-size="{{ $idx === 0 ? $defaultSizeRange : 'Size '.$sz }}">
                                {{ $sz }}
                            </a>
                        @endforeach
                    </div>
                    <div class="text-secondary" style="font-size: 0.74rem;">
                        Chọn lấy đủ các size của mẫu hoặc chọn size cụ thể để ghi chú nhanh khi nhắn Zalo.
                    </div>
                </div>

                <!-- Square Minimalist Stepper + Deep Forest Zalo CTA -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <div class="ws-qty-box">
                        <a href="javascript:void(0)" role="button" class="ws-qty-step js-detail-qty-step" data-step="-1" aria-label="Giảm 1">&minus;</a>
                        <input id="detailQuantity" type="number" class="ws-qty-input" value="{{ $moq }}" min="{{ $moq }}" max="{{ max($moq, $product->stock, 1000) }}" aria-label="Số lượng dự kiến nhập sỉ">
                        <a href="javascript:void(0)" role="button" class="ws-qty-step js-detail-qty-step" data-step="1" aria-label="Tăng 1">+</a>
                    </div>

                    <a href="{{ $zaloHref }}"
                       target="_blank"
                       rel="noopener"
                       class="ws-btn-brand flex-grow-1 gap-2 js-zalo-pdp"
                       data-site="{{ $siteName }}"
                       data-sku="{{ $product->sku }}"
                       data-name="{{ $product->name }}">
                        <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                        <span>{{ $settings['pdp_zalo_label'] ?? 'Nhắn Zalo lấy sỉ mẫu này' }}</span>
                    </a>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-secondary pt-1 mb-2">
                    <span>Tối thiểu <strong class="text-dark">{{ $moq }} cái/mẫu</strong> (không bán lẻ)</span>
                    <span>Ước tính: <strong class="text-dark fs-6" id="detailLiveSubtotal">{{ \App\Models\Product::formatVnd($product->price * $moq) }}</strong></span>
                </div>

                <div class="small text-secondary border-top pt-2">
                    <i class="bi bi-clipboard-check me-1"></i>Tự copy sẵn mã mẫu &amp; SL gửi vào Zalo <strong>{{ $zaloDisplay }}</strong> · {{ $settings['pdp_return_note'] ?? 'Đổi hàng lỗi đường may/vải trong 7 ngày' }}
                </div>
            </div>

            <!-- Col 3: Right Sidebar -->
            <div class="col-lg-3 d-flex flex-column gap-3">
                <div class="ws-policy-box">
                    <div class="small fw-bold text-uppercase mb-2" style="color: var(--ws-brand); letter-spacing: 0.06em;">
                        {{ $settings['footer_policy_heading'] ?? 'Chính sách giá sỉ' }}
                    </div>
                    <ul class="small text-secondary ps-3 mb-2 d-flex flex-column gap-1">
                        @foreach ($pdpPolicyLines as $line)
                            <li>{{ $line }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ $zaloHref }}" target="_blank" rel="noopener" class="small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--ws-zalo);">
                        <img src="{{ asset('images/zalo-logo.svg') }}" alt="Zalo" class="ws-zalo-icon">
                        <span>Chat Zalo tư vấn sỉ &rarr;</span>
                    </a>
                </div>

                <div class="ws-sidebar-card">
                    <div class="ws-sidebar-title">{{ $settings['footer_cat_heading'] ?? 'Danh mục sỉ' }}</div>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        @foreach ($categories as $cat)
                            <li class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('home', ['category' => $cat->slug]) }}#catalog" class="text-decoration-none">{{ $cat->name }}</a>
                                <span class="text-secondary">{{ $cat->products_count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($relatedProducts->isNotEmpty())
                    <div class="ws-sidebar-card">
                        <div class="ws-sidebar-title">{{ $settings['related_heading'] ?? 'Mẫu sỉ cùng danh mục' }}</div>
                        <div class="d-flex flex-column gap-3">
                            @foreach ($relatedProducts as $rel)
                                <a href="{{ route('products.show', $rel->slug) }}" class="d-flex gap-2 text-decoration-none align-items-start">
                                    <img src="{{ $rel->imageUrl() }}" alt="{{ $rel->name }}" class="ws-mini-thumb" loading="lazy">
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="small fw-medium text-dark lh-sm mb-1">{{ $rel->name }}</div>
                                        <div class="small ws-price-accent">{{ \App\Models\Product::formatVnd($rel->price) }}/c</div>
                                        <div class="text-secondary" style="font-size: 0.72rem;">Từ {{ $rel->minimumOrderQty() }} cái</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Below Fold: 3 Underline Tabs -->
        <section class="mb-5">
            <ul class="nav ws-pdp-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="tab-spec-link" data-bs-toggle="tab" href="#tab-spec" role="tab" aria-controls="tab-spec" aria-selected="true">{{ $settings['size_chart_heading'] ?? 'Bảng size tham khảo (S – XL)' }}</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-return-link" data-bs-toggle="tab" href="#tab-return" role="tab" aria-controls="tab-return" aria-selected="false">{{ $settings['pdp_specs_heading'] ?? 'Chất liệu & Quy cách đóng sỉ' }}</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-ship-link" data-bs-toggle="tab" href="#tab-ship" role="tab" aria-controls="tab-ship" aria-selected="false">Hướng dẫn đặt sỉ qua Zalo</a>
                </li>
            </ul>
            <div class="tab-content small text-secondary py-2">
                <div class="tab-pane fade show active" id="tab-spec" role="tabpanel" aria-labelledby="tab-spec-link">
                    @if ($product->description)
                        <div class="mb-3 text-dark">{!! nl2br(e($product->description)) !!}</div>
                    @endif
                    @if ($sizeChart !== [])
                        <div class="table-responsive" style="max-width: 640px;">
                            <table class="table table-bordered table-sm align-middle text-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Size</th>
                                        <th>Cân nặng (kg)</th>
                                        <th>Ngực (cm)</th>
                                        <th>Eo (cm)</th>
                                        <th>Mông (cm)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sizeChart as $row)
                                        <tr>
                                            <td class="fw-semibold">{{ $row['size'] ?? '' }}</td>
                                            <td>{{ $row['weight'] ?? '' }}</td>
                                            <td>{{ $row['bust'] ?? '' }}</td>
                                            <td>{{ $row['waist'] ?? '' }}</td>
                                            <td>{{ $row['hip'] ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                <div class="tab-pane fade" id="tab-return" role="tabpanel" aria-labelledby="tab-return-link">
                    <ul class="ps-3 mb-0 d-flex flex-column gap-1">
                        @foreach ($pdpPolicyLines as $line)
                            <li>{{ $line }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="tab-pane fade" id="tab-ship" role="tabpanel" aria-labelledby="tab-ship-link">
                    <p class="mb-0">Chọn mẫu, bậc số lượng sỉ (tối thiểu {{ $moq }} cái/mẫu) và kích thước, sau đó bấm <strong>{{ $settings['pdp_zalo_label'] ?? 'Nhắn Zalo lấy sỉ mẫu này' }}</strong> để gửi trực tiếp qua Zalo <strong>{{ $zaloDisplay }}</strong>.</p>
                </div>
            </div>
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section class="mb-4" aria-labelledby="relatedHeading">
                <div class="ws-section-head">
                    <div>
                        <div class="ws-eyebrow">{{ $settings['related_eyebrow'] ?? 'Gợi ý nhập kèm' }}</div>
                        <h2 id="relatedHeading" class="ws-section-title">{{ $settings['related_heading'] ?? 'Mẫu sỉ cùng danh mục' }}</h2>
                    </div>
                    <a href="{{ route('home') }}#catalog" class="small fw-semibold text-decoration-none" style="color: var(--ws-brand);">Xem tất cả &rarr;</a>
                </div>
                <div class="row row-cols-2 row-cols-lg-4 g-4">
                    @foreach ($relatedProducts as $item)
                        <div class="col">
                            <article class="ws-product-card h-100 d-flex flex-column">
                                <a href="{{ route('products.show', $item->slug) }}" class="ws-portrait-wrap mb-2">
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" loading="lazy">
                                    <span class="ws-moq-tag">Từ {{ $item->minimumOrderQty() }} cái</span>
                                </a>
                                <h3 class="ws-product-title">
                                    <a href="{{ route('products.show', $item->slug) }}">{{ $item->name }}</a>
                                </h3>
                                <div class="ws-price-accent mt-auto">{{ \App\Models\Product::formatVnd($item->price) }}/c</div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script>
        window.PRODUCT_TIERS = @json($tiers);
    </script>
@endsection
