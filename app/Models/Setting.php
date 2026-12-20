<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    private static ?array $cache = null;

    /**
     * Single source of truth for default editable storefront content.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'Min House',
            'brand_badge' => 'Sỉ Only',
            'site_tagline' => 'Chuyên Sỉ Thời Trang Thiết Kế — Không Bán Lẻ',
            'announce_text' => 'Chuyên bán sỉ (B2B) — Không bán lẻ · Tối thiểu từ 5 cái/mẫu',
            'zalo_phone' => '0901 234 567',
            'zalo_url' => '',
            'min_order_qty' => '10',
            'min_order_amount' => '2000000',

            'hero_eyebrow' => 'Showroom Chuyên Sỉ · B2B',
            'hero_title' => 'Thời trang thiết kế giá sỉ cho shop & đại lý',
            'hero_subtitle' => 'Nguồn hàng sẵn kho thiết kế riêng, chỉ bán sỉ không bán lẻ — báo giá minh bạch theo bậc số lượng và chốt đơn nhanh trực tiếp qua Zalo.',
            'hero_cta_primary' => 'Xem bảng mẫu sỉ',
            'hero_cta_zalo' => 'Nhắn Zalo lấy sỉ',
            'hero_image' => 'images/fashion/hero-lookbook.jpg',
            'hero_metrics' => [
                ['title' => 'Từ 5 cái', 'subtitle' => 'MOQ mỗi mẫu'],
                ['title' => '3 bậc giá', 'subtitle' => 'Chiết khấu sâu'],
                ['title' => 'Zalo 1:1', 'subtitle' => 'Chốt đơn nhanh'],
            ],

            'cat_eyebrow' => 'Phân loại dòng hàng',
            'cat_heading' => 'Danh mục chuyên sỉ',
            'catalog_eyebrow' => 'Catalogue sẵn kho',
            'catalog_heading' => 'Bảng mẫu sỉ mới nhất',
            'card_zalo_label' => 'Nhắn Zalo lấy sỉ',

            'manifesto_title' => 'PURE WHOLESALE • DIRECT TO ZALO',
            'b2b_heading' => 'Quy trình nhập sỉ nhanh gọn cho shop & đại lý',
            'manifesto_subtitle' => 'Chỉ bán sỉ — không bán lẻ · Chiết khấu sâu theo số lượng & đại lý toàn quốc',
            'b2b_cta_label' => 'Nhắn Zalo nhận bảng giá sỉ',
            'b2b_steps' => [
                ['num' => '01', 'title' => 'Chọn mẫu & xem bậc giá', 'desc' => 'Ước tính ngay đơn giá theo số lượng 5, 20 hoặc 50+ cái trực tiếp trên từng mẫu.'],
                ['num' => '02', 'title' => 'Chốt size & màu qua Zalo', 'desc' => 'Bấm nút Zalo để copy sẵn mã SKU & số lượng, nhân viên báo tồn kho ngay.'],
                ['num' => '03', 'title' => 'Đóng kiện & gửi chành xe', 'desc' => 'Xuất hàng nhanh trong ngày, bao đổi mới 7 ngày với mọi lỗi sản xuất.'],
            ],

            'pdp_zalo_label' => 'Nhắn Zalo lấy sỉ mẫu này',
            'pdp_return_note' => 'Đổi hàng lỗi đường may/vải trong 7 ngày',
            'pdp_specs_eyebrow' => 'Thông tin sản xuất',
            'pdp_specs_heading' => 'Chất liệu & Quy cách đóng sỉ',
            'pdp_policy_lines' => implode("\n", [
                'Định mức tối thiểu toàn đơn: 10 SP hoặc từ 2.000.000₫.',
                'Hỗ trợ giao nhanh nội thành và đóng kiện gửi chành xe toàn quốc.',
                'Bảo hành đổi mới 100% lỗi sản xuất trong vòng 7 ngày kể từ khi nhận hàng.',
            ]),
            'size_chart_eyebrow' => 'Thông số chuẩn form',
            'size_chart_heading' => 'Bảng size tham khảo (S – XL)',
            'size_chart' => [
                ['size' => 'S', 'weight' => '43 – 49', 'bust' => '82 – 86', 'waist' => '64 – 68', 'hip' => '86 – 90'],
                ['size' => 'M', 'weight' => '50 – 55', 'bust' => '86 – 90', 'waist' => '68 – 72', 'hip' => '90 – 94'],
                ['size' => 'L', 'weight' => '56 – 62', 'bust' => '90 – 94', 'waist' => '72 – 76', 'hip' => '94 – 98'],
                ['size' => 'XL', 'weight' => '63 – 68', 'bust' => '94 – 98', 'waist' => '76 – 80', 'hip' => '98 – 102'],
            ],
            'related_eyebrow' => 'Gợi ý nhập kèm',
            'related_heading' => 'Mẫu sỉ cùng danh mục',

            'footer_about' => 'Tuyệt đối không bán lẻ 1–2 cái, giữ vững biên lợi nhuận và chính sách giá ổn định cho các shop & đại lý nhập hàng.',
            'footer_cat_heading' => 'Danh mục sỉ',
            'footer_policy_heading' => 'Chính sách lấy sỉ',
            'footer_policy_lines' => implode("\n", [
                'Tối thiểu từ 5–10 sản phẩm/mẫu (theo MOQ)',
                'Tổng đơn sỉ từ 10 SP hoặc 2.000.000₫',
                'Chiết khấu sâu bậc 20 cái & 50 cái/mẫu',
                'Chốt size/màu & gửi chành trực tiếp qua Zalo',
            ]),
            'footer_copyright' => '© 2026 Min House. Catalogue chuyên sỉ thời trang — Không bán lẻ.',
        ];
    }

    public static function allMap(): array
    {
        if (self::$cache === null) {
            self::$cache = self::query()->pluck('value', 'key')->all();
        }

        return self::$cache;
    }

    /**
     * Merged settings with defaults and decoded JSON arrays for storefront & CMS rendering.
     *
     * @return array<string, mixed>
     */
    public static function resolved(): array
    {
        $defaults = self::defaults();
        $stored = self::allMap();
        $result = $defaults;

        foreach ($stored as $key => $val) {
            if ($val === null) {
                continue;
            }
            if (isset($defaults[$key]) && is_array($defaults[$key])) {
                $decoded = json_decode((string) $val, true);
                if (is_array($decoded)) {
                    $result[$key] = $decoded;
                }
            } elseif ($val !== '' || in_array($key, ['zalo_url'], true)) {
                $result[$key] = $val;
            }
        }

        return $result;
    }

    /**
     * @return list<string>
     */
    public static function splitLines(string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []),
            fn (string $line): bool => $line !== '',
        ));
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $map = self::allMap();
        if (array_key_exists($key, $map) && $map[$key] !== null && $map[$key] !== '') {
            return (string) $map[$key];
        }

        $fallback = self::defaults()[$key] ?? null;

        return $default ?? (is_string($fallback) ? $fallback : null);
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            $encoded = is_array($value) ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE) : $value;
            self::query()->updateOrCreate(['key' => $key], ['value' => $encoded]);
        }
        self::$cache = null;
    }

    public static function clearCache(): void
    {
        self::$cache = null;
    }
}
