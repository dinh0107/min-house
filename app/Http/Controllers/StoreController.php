<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'featured');

        $categories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->with(['products' => fn ($q) => $q->where('is_active', true)->orderByDesc('is_featured')->limit(1)])
            ->get();

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $bestSellers = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $query = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            });

        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->orderByDesc('id'),
            default => $query->orderByDesc('is_featured')->orderByDesc('id'),
        };

        $settings = Setting::resolved();

        return view('store.index', [
            'settings' => $settings,
            'zaloUrl' => self::resolveZaloUrl($settings),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'bestSellers' => $bestSellers,
            'search' => $search,
            'sort' => $sort,
            'products' => $query->paginate(12)->withQueryString(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        $categories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->get();

        $relatedProducts = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id ?? 0])
            ->orderByDesc('is_featured')
            ->limit(4)
            ->get();

        $settings = Setting::resolved();

        return view('store.show', [
            'settings' => $settings,
            'zaloUrl' => self::resolveZaloUrl($settings),
            'categories' => $categories,
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public static function resolveZaloUrl(array $settings): string
    {
        $custom = trim((string) ($settings['zalo_url'] ?? ''));
        if ($custom !== '' && str_starts_with($custom, 'http')) {
            return $custom;
        }

        $phone = preg_replace('/\D+/', '', (string) ($settings['zalo_phone'] ?? $settings['hotline'] ?? '0901234567'));

        return 'https://zalo.me/'.($phone !== '' ? $phone : '0901234567');
    }
}
