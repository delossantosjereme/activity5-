<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::query();

        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('manufacturer', 'like', "%{$searchTerm}%")
                    ->orWhere('code', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $perPage = min(max((int) $request->query('per_page', 12), 1), 500);
        $products = $query->latest()->paginate($perPage);

        return response()->json($products, 200);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('products', 'public');
            $validated['photo'] = asset('storage/' . $path);
        }

        $product = Product::create($validated);

        return response()->json([
            'message' => 'Product created successfully!',
            'product' => $product,
        ], 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product, 200);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'code'               => 'sometimes|required|string|max:12|unique:products,code,' . $product->id,
            'name'               => 'sometimes|required|string|max:100',
            'description'        => 'sometimes|required|string',
            'manufacturer'       => 'sometimes|required|string|max:100',
            'photo'              => 'sometimes|image|mimes:jpeg,png,jpg,webp|max:2048',
            'price'              => 'sometimes|required|numeric|between:0,99999.99',
            'cost'               => 'sometimes|required|numeric|between:0,99999.99',
            'inventory_quantity' => 'sometimes|required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('products', 'public');
            $validated['photo'] = asset('storage/' . $path);
        }

        $product->update($validated);

        return response()->json([
            'message' => 'Product updated successfully!',
            'product' => $product,
        ], 200);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully!',
        ], 200);
    }

    /**
     * 12 sample queries against the products table.
     */
    public function queries(): JsonResponse
    {
        // 1. Get all products
        $allProducts = Product::all();

        // 2. Find a product by ID
        $productById = Product::find(1);

        // 3. Get products with price greater than 100 (WHERE)
        $expensiveProducts = Product::where('price', '>', 100)->get();

        // 4. Get products with price between 50 and 500 (WHERE BETWEEN)
        $priceRangeProducts = Product::whereBetween('price', [50, 500])->get();

        // 5. Search products by name (LIKE)
        $searchResults = Product::where('name', 'like', '%a%')->get();

        // 6. Get the 5 most expensive products (ORDER BY + LIMIT)
        $topExpensive = Product::orderBy('price', 'desc')->limit(5)->get();

        // 7. Get products that are low on stock (WHERE + ORDER BY)
        $lowStock = Product::where('inventory_quantity', '<=', 10)
            ->orderBy('inventory_quantity')
            ->get();

        // 8. Get products that have no photo yet (WHERE NULL)
        $noPhoto = Product::whereNull('photo')->get();

        // 9. Get only the names of all products (PLUCK)
        $productNames = Product::pluck('name');

        // 10. Get aggregates: count, total, average, min, max price
        $aggregates = Product::selectRaw('
            COUNT(*) as total_products,
            COALESCE(SUM(price), 0) as total_price,
            COALESCE(AVG(price), 0) as average_price,
            COALESCE(MIN(price), 0) as lowest_price,
            COALESCE(MAX(price), 0) as highest_price
        ')->first();

        // 11. Count products per category (JOIN + GROUP BY)
        $perCategory = Product::query()
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->select('categories.name', DB::raw('COUNT(products.id) as product_count'))
            ->get();

        // 12. Paginate products, 12 per page
        $paginated = Product::latest()->paginate(12);

        return response()->json([
            '1_all_products' => $allProducts,
            '2_product_by_id' => $productById,
            '3_price_greater_than_100' => $expensiveProducts,
            '4_price_between_50_and_500' => $priceRangeProducts,
            '5_search_name_like_a' => $searchResults,
            '6_top_5_most_expensive' => $topExpensive,
            '7_low_stock_products' => $lowStock,
            '8_products_without_photo' => $noPhoto,
            '9_product_names' => $productNames,
            '10_aggregates' => $aggregates,
            '11_products_per_category' => $perCategory,
            '12_paginated' => $paginated,
        ], 200);
    }
}
