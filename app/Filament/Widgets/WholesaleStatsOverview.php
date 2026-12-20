<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\VisitorLocation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WholesaleStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalProducts = Product::query()->count();
        $activeProducts = Product::query()->where('is_active', true)->count();
        $categoriesCount = Category::query()->count();
        $locationsCount = VisitorLocation::query()->count();
        $zaloPhone = Setting::getValue('zalo_phone', '0901 234 567');

        return [
            Stat::make('Tổng mẫu sỉ', (string) $totalProducts)
                ->description("{$activeProducts} mẫu đang hiển thị · {$categoriesCount} danh mục")
                ->color('primary'),
            Stat::make('Vị trí khách ghi nhận', (string) $locationsCount)
                ->description('Lượt khách cấp quyền vị trí GPS')
                ->color('info'),
            Stat::make('Zalo chốt sỉ trực tiếp', (string) $zaloPhone)
                ->description('Khách bấm đặt sỉ chuyển thẳng sang Zalo')
                ->color('success'),
        ];
    }
}
