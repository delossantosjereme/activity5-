<?php

namespace App\Http\Controllers;

use App\Http\Resources\V1\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductsController extends Controller
{
    use ApiResponses;

    private const SORTABLE_COLUMNS = ['name', 'price', 'created_at'];
    private const CACHE_TTL = 300;

    /**
     * Display a paginated listing of the resource.
     */
    public function index(Request $request, ?int $page = null)
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $sort = in_array($request->query('sort'), self::SORTABLE_COLUMNS, true)
            ? $request->query('sort')
            : 'created_at';
        $direction = $request->query('dir') === 'asc' ? 'asc' : 'desc';
        $search = trim((string) $request->query('search', ''));

        $cacheKey = 'products:index:' . md5(implode('|', [$page, $perPage, $sort, $direction, $search]));

        $products = Cache::remember($cacheKey, self::CACHE_TTL, function () use ($perPage, $sort, $direction, $search, $page) {
            return Product::query()
                ->select('id', 'category_id', 'name', 'price', 'created_at')
                ->with('category:id,name')
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('products.name', 'like', "%{$search}%")
                            ->orWhereHas('category', function ($c) use ($search) {
                                $c->where('name', 'like', "%{$search}%");
                            });
                    });
                })
                ->orderBy($sort, $direction)
                ->orderBy('id')
                ->paginate($perPage, ['*'], 'page', $page);
        });

        return $this->ok('Products retrieved successfully', $products);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('category');

        return $this->ok('Product retrieved successfully', new ProductResource($product));
    }

    /**
     * Overall product stats (KPIs) — one aggregate query + two indexed lookups.
     */
    public function stats()
    {
        $stats = Cache::remember('products:stats', self::CACHE_TTL, function () {
            $row = Product::selectRaw('
                COUNT(*) as total_products,
                COALESCE(SUM(price), 0) as total_price,
                COALESCE(AVG(price), 0) as average_price,
                COALESCE(MAX(price), 0) as highest_price,
                COALESCE(MIN(price), 0) as lowest_price,
                SUM(price >= 3) as price_gte_count
            ')->first();

            $electronicsId = Category::where('name', 'Electronics')->value('id');
            $electronicsCount = $electronicsId
                ? Product::where('category_id', $electronicsId)->count()
                : 0;

            return [
                'total_products' => (int) $row->total_products,
                'price_gte_count' => (int) $row->price_gte_count,
                'electronics_count' => $electronicsCount,
                'total_price' => (float) $row->total_price,
                'average_price' => (float) $row->average_price,
                'highest_price' => (float) $row->highest_price,
                'lowest_price' => (float) $row->lowest_price,
            ];
        });

        return $this->ok('Product stats retrieved successfully', $stats);
    }

    /**
     * Per-category aggregates — single grouped query.
     */
    public function categoryStats()
    {
        $stats = Cache::remember(
            'products:category-stats',
            self::CACHE_TTL,
            fn () => $this->categoryStatsQuery()->get()
        );

        return $this->ok('Category stats retrieved successfully', $stats);
    }

    /**
     * Small product lists for the dashboard — LIMIT-ed queries + sampled price curve.
     */
    public function highlights()
    {
        $highlights = Cache::remember('products:highlights', self::CACHE_TTL, function () {
            $columns = ['id', 'name', 'price'];

            $maxId = (int) Product::max('id');
            $step = max((int) floor($maxId / 100), 1);

            return [
                'first_five' => Product::select($columns)->oldest('id')->limit(5)->get(),
                'top_expensive' => Product::select($columns)->orderByDesc('price')->limit(5)->get(),
                'top_cheapest' => Product::select($columns)->orderBy('price')->limit(5)->get(),
                'price_curve' => Product::select($columns)
                    ->whereIn('id', range(1, $maxId, $step))
                    ->orderBy('price')
                    ->get(),
            ];
        });

        return $this->ok('Product highlights retrieved successfully', $highlights);
    }

    private function categoryStatsQuery()
    {
        return Product::query()
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->select(
                'categories.name',
                DB::raw('COUNT(products.id) as product_count'),
                DB::raw('SUM(products.price) as total_price'),
                DB::raw('AVG(products.price) as avg_price'),
                DB::raw('MIN(products.price) as min_price')
            );
    }
}
