<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'sku',
    'price',
    'compare_price',
    'stock',
    'moq',
    'tier2_qty',
    'tier2_price',
    'tier3_qty',
    'tier3_price',
    'wholesale_tiers',
    'size_range',
    'colors',
    'image',
    'short_description',
    'description',
    'is_active',
    'is_featured',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_price' => 'integer',
            'stock' => 'integer',
            'moq' => 'integer',
            'tier2_qty' => 'integer',
            'tier2_price' => 'integer',
            'tier3_qty' => 'integer',
            'tier3_price' => 'integer',
            'wholesale_tiers' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function minimumOrderQty(): int
    {
        return max(1, (int) ($this->moq ?: 5));
    }

    /**
     * Ordered wholesale pricing tiers from lowest qty (MOQ) to highest qty.
     *
     * @return list<array{min_qty: int, max_qty: ?int, price: int, label: string}>
     */
    public function pricingTiers(): array
    {
        $moq = $this->minimumOrderQty();
        $extra = [];

        if (is_array($this->wholesale_tiers)) {
            foreach ($this->wholesale_tiers as $row) {
                $minQty = (int) ($row['min_qty'] ?? 0);
                $price = (int) ($row['price'] ?? 0);
                if ($minQty > $moq && $price > 0) {
                    $extra[$minQty] = $price;
                }
            }
        } else {
            if ($this->tier2_qty && $this->tier2_price && $this->tier2_qty > $moq) {
                $extra[(int) $this->tier2_qty] = (int) $this->tier2_price;
            }
            if ($this->tier3_qty && $this->tier3_price && $this->tier3_qty > $moq) {
                $extra[(int) $this->tier3_qty] = (int) $this->tier3_price;
            }
        }

        ksort($extra);

        $tiers = [
            ['min_qty' => $moq, 'price' => (int) $this->price],
        ];
        foreach ($extra as $minQty => $price) {
            $tiers[] = ['min_qty' => $minQty, 'price' => $price];
        }

        $result = [];
        $count = count($tiers);
        for ($i = 0; $i < $count; $i++) {
            $min = $tiers[$i]['min_qty'];
            $max = isset($tiers[$i + 1]) ? $tiers[$i + 1]['min_qty'] - 1 : null;
            $label = $max ? "{$min} – {$max} cái" : "Từ {$min} cái trở lên";
            $result[] = [
                'min_qty' => $min,
                'max_qty' => $max,
                'price' => $tiers[$i]['price'],
                'label' => $label,
            ];
        }

        return $result;
    }

    public function unitPriceForQuantity(int $quantity): int
    {
        $unitPrice = (int) $this->price;

        foreach ($this->pricingTiers() as $tier) {
            if ($quantity >= $tier['min_qty']) {
                $unitPrice = $tier['price'];
            }
        }

        return $unitPrice;
    }

    public function lowestWholesalePrice(): int
    {
        $tiers = $this->pricingTiers();

        return $tiers[count($tiers) - 1]['price'];
    }

    public function imageUrl(): string
    {
        return self::mediaUrl($this->image);
    }

    public static function mediaUrl(?string $path, string $fallback = 'images/placeholder.svg'): string
    {
        if (! $path) {
            return asset($fallback);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');

        // Bundled storefront assets under public/images always resolve locally even when MEDIA_DISK=s3.
        if (str_starts_with($clean, 'images/')) {
            return asset($clean);
        }

        $disk = (string) config('filesystems.media_disk', 'public_root');

        return $disk === 'public_root'
            ? asset($clean)
            : Storage::disk($disk)->url($clean);
    }

    public static function formatVnd(int $amount): string
    {
        return number_format($amount, 0, ',', '.').'₫';
    }
}
