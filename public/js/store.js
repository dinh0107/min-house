(function () {
    'use strict';

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = String(text ?? '');
        return div.innerHTML;
    }

    function formatVnd(amount) {
        return Number(amount || 0).toLocaleString('vi-VN') + '₫';
    }

    function showToast(message) {
        const container = document.getElementById('shopToastWrap');
        if (!container) return;

        const el = document.createElement('div');
        el.className = 'alert alert-dark shadow-sm rounded-0 d-flex align-items-center justify-content-between gap-2 mb-2 py-2 px-3';
        el.setAttribute('role', 'status');
        el.innerHTML = `
            <span class="small">${escapeHtml(message)}</span>
            <a href="javascript:void(0)" role="button" class="text-decoration-none fw-bold ms-2" aria-label="Đóng thông báo">&times;</a>
        `;
        el.querySelector('a').addEventListener('click', () => el.remove());
        container.appendChild(el);
        window.setTimeout(() => el.remove(), 4500);
    }

    function copyTextQuietly(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).catch(() => {});
        }
    }

    // Live Wholesale Tier Price Calculator on Product Detail Page
    function updateDetailPricing() {
        const input = document.getElementById('detailQuantity');
        const tiers = window.PRODUCT_TIERS;
        if (!input || !Array.isArray(tiers) || tiers.length === 0) return;

        const moq = Number(input.getAttribute('min') || 5);
        const max = Number(input.getAttribute('max') || 10000);
        const qty = Math.min(max, Math.max(moq, Number(input.value || moq)));

        let activeTierIndex = 0;
        let activePrice = tiers[0].price;
        tiers.forEach((tier, index) => {
            if (qty >= tier.min_qty) {
                activeTierIndex = index;
                activePrice = tier.price;
            }
        });

        document.querySelectorAll('.ws-tier-box').forEach((box, idx) => {
            box.classList.toggle('active', idx === activeTierIndex);
        });

        const unitEl = document.getElementById('detailLiveUnitPrice');
        const subEl = document.getElementById('detailLiveSubtotal');
        if (unitEl) unitEl.textContent = formatVnd(activePrice);
        if (subEl) subEl.textContent = formatVnd(activePrice * qty);
    }

    document.addEventListener('click', (event) => {
        const detailStep = event.target.closest('.js-detail-qty-step');
        if (detailStep) {
            event.preventDefault();
            const input = document.getElementById('detailQuantity');
            if (!input) return;
            const step = Number(detailStep.dataset.step || 0);
            const min = Number(input.getAttribute('min') || 5);
            const max = Number(input.getAttribute('max') || 10000);
            const next = Math.min(max, Math.max(min, Number(input.value || min) + step));
            input.value = String(next);
            updateDetailPricing();
            return;
        }

        const detailPreset = event.target.closest('.js-detail-qty-set');
        if (detailPreset) {
            event.preventDefault();
            const input = document.getElementById('detailQuantity');
            if (!input) return;
            const target = Number(detailPreset.dataset.qty || 5);
            const max = Number(input.getAttribute('max') || 10000);
            input.value = String(Math.min(max, target));
            updateDetailPricing();
            return;
        }

        const sizeBtn = event.target.closest('.js-select-size');
        if (sizeBtn) {
            event.preventDefault();
            document.querySelectorAll('.js-select-size').forEach((el) => el.classList.remove('active'));
            sizeBtn.classList.add('active');
            const label = document.getElementById('selectedSizeLabel');
            if (label) label.textContent = sizeBtn.dataset.size || '';
            return;
        }

        // Copy pre-filled wholesale summary before opening Zalo in a new tab
        const zaloPdp = event.target.closest('.js-zalo-pdp');
        if (zaloPdp) {
            const qty = document.getElementById('detailQuantity')?.value || '5';
            const size = document.getElementById('selectedSizeLabel')?.textContent?.trim() || 'S / M / L / XL';
            const unit = document.getElementById('detailLiveUnitPrice')?.textContent?.trim() || '';
            const total = document.getElementById('detailLiveSubtotal')?.textContent?.trim() || '';
            const summary = `[${zaloPdp.dataset.site}] Hỏi sỉ mẫu ${zaloPdp.dataset.sku} - ${zaloPdp.dataset.name} | SL: ${qty} cái | Size: ${size} | Giá sỉ: ${unit}/c (Tạm tính ${total})`;
            copyTextQuietly(summary);
            showToast(`Đã copy mã mẫu ${zaloPdp.dataset.sku} (${qty} cái) — dán vào Zalo để chốt sỉ nhanh!`);
            return;
        }

        const zaloCard = event.target.closest('.js-zalo-card');
        if (zaloCard) {
            const summary = `[${zaloCard.dataset.site}] Hỏi sỉ mẫu ${zaloCard.dataset.sku} - ${zaloCard.dataset.name} (MOQ từ ${zaloCard.dataset.moq} cái, giá sỉ ${zaloCard.dataset.price}/c)`;
            copyTextQuietly(summary);
            showToast(`Đã copy mã ${zaloCard.dataset.sku} — dán vào Zalo để nhận báo giá sỉ!`);
        }
    });

    const detailInput = document.getElementById('detailQuantity');
    if (detailInput) {
        detailInput.addEventListener('input', updateDetailPricing);
        updateDetailPricing();
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === ' ' && event.target.matches('a[role="button"]')) {
            event.preventDefault();
            event.target.click();
        }
    });

    // Request browser geolocation once per session on storefront visit
    const locationEndpoint = window.VISITOR_LOCATION_URL || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const LOCATION_CACHE_KEY = 'mh_visitor_location_v1';

    function renderLocationBadge(label) {
        const badge = document.getElementById('visitorLocationBadge');
        const text = document.getElementById('visitorLocationText');
        if (!badge || !text || !label) return;
        text.textContent = label;
        badge.classList.remove('d-none');
    }

    function captureVisitorLocation(force) {
        if (!locationEndpoint || !('geolocation' in navigator)) return;

        if (!force) {
            const cached = window.sessionStorage.getItem(LOCATION_CACHE_KEY);
            if (cached) {
                if (cached !== 'denied') {
                    renderLocationBadge(cached);
                }
                return;
            }
        }

        navigator.geolocation.getCurrentPosition(
            async (pos) => {
                const payload = {
                    latitude: pos.coords.latitude,
                    longitude: pos.coords.longitude,
                    accuracy: pos.coords.accuracy,
                    page_url: window.location.pathname + window.location.search,
                };

                try {
                    const res = await fetch(locationEndpoint, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await res.json().catch(() => ({}));
                    const label = data.address || `${payload.latitude.toFixed(4)}, ${payload.longitude.toFixed(4)}`;
                    window.sessionStorage.setItem(LOCATION_CACHE_KEY, label);
                    renderLocationBadge(label);
                } catch (_err) {
                    // Fail silently so storefront UX is never blocked
                }
            },
            () => {
                window.sessionStorage.setItem(LOCATION_CACHE_KEY, 'denied');
            },
            { enableHighAccuracy: false, timeout: 8000, maximumAge: 300000 }
        );
    }

    document.addEventListener('click', (event) => {
        if (event.target.closest('.js-request-location')) {
            event.preventDefault();
            captureVisitorLocation(true);
        }
    });

    captureVisitorLocation(false);
})();
