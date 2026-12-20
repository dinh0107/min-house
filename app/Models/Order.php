<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_code',
    'customer_name',
    'shop_name',
    'customer_email',
    'customer_phone',
    'customer_address',
    'note',
    'total_amount',
    'total_quantity',
    'status',
    'mail_status',
    'mail_error',
])]
class Order extends Model
{
    public const STATUSES = [
        'pending' => ['label' => 'Chờ xác nhận sỉ', 'badge' => 'text-bg-warning', 'color' => 'warning'],
        'confirmed' => ['label' => 'Đã chốt đơn sỉ', 'badge' => 'text-bg-info', 'color' => 'info'],
        'shipping' => ['label' => 'Đang giao chành/vận chuyển', 'badge' => 'text-bg-primary', 'color' => 'primary'],
        'completed' => ['label' => 'Hoàn thành', 'badge' => 'text-bg-success', 'color' => 'success'],
        'cancelled' => ['label' => 'Đã huỷ', 'badge' => 'text-bg-secondary', 'color' => 'gray'],
    ];

    protected static function booted(): void
    {
        // Restore stock once whenever an active wholesale order transitions to cancelled.
        static::updated(function (self $order): void {
            if (
                $order->wasChanged('status')
                && $order->status === 'cancelled'
                && $order->getOriginal('status') !== 'cancelled'
            ) {
                $order->loadMissing('items');
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::query()->whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
            }
        });
    }

    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'total_quantity' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function statusBadgeClass(): string
    {
        return self::STATUSES[$this->status]['badge'] ?? 'text-bg-secondary';
    }

    public function statusColor(): string
    {
        return self::STATUSES[$this->status]['color'] ?? 'gray';
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return array_map(fn (array $meta): string => $meta['label'], self::STATUSES);
    }
}
