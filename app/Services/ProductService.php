<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function query(): Builder
    {
        return Product::query()->with(['brand', 'categories', 'images']);
    }

    public function getFiltered(array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->query()->active()->published();

        if (!empty($filters['category'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        if (!empty($filters['brand'])) {
            $query->whereHas('brand', function ($q) use ($filters) {
                $q->where('slug', $filters['brand']);
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['rating'])) {
            $query->whereHas('reviews', function ($q) use ($filters) {
                $q->where('rating', '>=', $filters['rating'])
                  ->where('is_approved', true);
            });
        }

        if (!empty($filters['in_stock'])) {
            $query->where('stock', '>', 0);
        }

        if (!empty($filters['color'])) {
            $query->where('color', $filters['color']);
        }

        if (!empty($filters['size'])) {
            $query->where('size', $filters['size']);
        }

        if (!empty($filters['material'])) {
            $query->where('material', $filters['material']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('description', 'ilike', "%{$search}%")
                  ->orWhere('sku', 'ilike', "%{$search}%");
            });
        }

        $sort = $filters['sort'] ?? 'newest';
        $query = $this->applySorting($query, $sort);

        $perPage = $filters['per_page'] ?? 12;

        return $query->paginate($perPage);
    }

    protected function applySorting(Builder $query, string $sort): Builder
    {
        return match ($sort) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            'popular' => $query->withCount('orderItems')->orderByDesc('order_items_count'),
            'rating' => $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating'),
            'discount' => $query->orderByDesc(DB::raw('CASE WHEN discount_price IS NOT NULL THEN (price - discount_price) / price * 100 ELSE 0 END')),
            default => $query->orderByDesc('created_at'),
        };
    }

    public function getFeatured(int $limit = 8): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()->active()->published()->featured()->limit($limit)->get();
    }

    public function getTrending(int $limit = 8): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()->active()->published()->trending()->limit($limit)->get();
    }

    public function getNewArrivals(int $limit = 8): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()->active()->published()->newArrivals()->limit($limit)->get();
    }

    public function getBestSellers(int $limit = 8): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()->active()->published()->bestSellers()->limit($limit)->get();
    }

    public function search(string $query, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()
            ->active()
            ->published()
            ->where(function ($q) use ($query) {
                $q->where('name', 'ilike', "%{$query}%")
                  ->orWhere('description', 'ilike', "%{$query}%")
                  ->orWhere('sku', 'ilike', "%{$query}%");
            })
            ->limit($limit)
            ->get();
    }
}
