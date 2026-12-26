<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function suggestions(Request $request): JsonResponse
    {
        $search = $request->string('q')->trim()->toString();

        if (Str::length($search) < 2) {
            return response()->json(['items' => []]);
        }

        $items = Product::with('category')
            ->where('is_active', true)
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($category) => $category->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (Product $product) => [
                'name' => $product->name,
                'category' => $product->category?->name,
                'price' => '৳'.number_format((float) $product->price, 2),
                'image_url' => $product->image_url,
                'url' => route('products.show', $product),
            ]);

        return response()->json(['items' => $items]);
    }

    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->string('search')->toString(), function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->integer('category'), fn ($query, int $categoryId) => $query->where('category_id', $categoryId))
            ->when($request->string('status')->toString(), function ($query, string $status) {
                if ($status === 'active') {
                    $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->when($request->string('stock')->toString() === 'low', fn ($query) => $query->where('stock', '<', 10))
            ->when($request->string('sort')->toString() === 'stock_low', fn ($query) => $query->orderBy('stock'))
            ->when($request->string('sort')->toString() === 'stock_high', fn ($query) => $query->orderByDesc('stock'))
            ->when($request->string('sort')->toString() === 'price_low', fn ($query) => $query->orderBy('price'))
            ->when($request->string('sort')->toString() === 'price_high', fn ($query) => $query->orderByDesc('price'))
            ->when(! in_array($request->string('sort')->toString(), ['stock_low', 'stock_high', 'price_low', 'price_high'], true), fn ($query) => $query->latest())
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'stats' => [
                'total' => Product::count(),
                'active' => Product::where('is_active', true)->count(),
                'low_stock' => Product::where('stock', '<', 10)->count(),
                'inventory_value' => Product::query()->get(['price', 'stock'])->sum(
                    fn (Product $product) => (float) $product->price * $product->stock
                ),
            ],
        ]);
    }

    public function catalog(Request $request): View
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->when($request->string('category')->toString(), fn ($query, $slug) => $query->whereHas('category', fn ($category) => $category->where('slug', $slug)))
            ->when($request->string('search')->toString(), fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'products' => $products,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $reviews = $product->reviews()->with('user')->where('is_approved', true)->latest()->get();

        return view('catalog.show', [
            'product' => $product->load('category'),
            'related' => Product::where('is_active', true)->where('category_id', $product->category_id)->whereKeyNot($product->getKey())->latest()->limit(4)->get(),
            'reviews' => $reviews,
            'averageRating' => $reviews->avg('rating'),
            'canReview' => auth()->check() && Order::query()
                ->where('user_id', auth()->id())
                ->where('status', 'delivered')
                ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))
                ->exists(),
            'userReview' => auth()->check()
                ? $product->reviews()->where('user_id', auth()->id())->first()
                : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['requires_advance_payment'] = $request->boolean('requires_advance_payment');
        Product::create($validated);

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validated($request, $product);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['requires_advance_payment'] = $request->boolean('requires_advance_payment');
        $product->update($validated);

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('status', 'Product status updated.');
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        return back()->with('status', 'Featured status updated.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash', $product ? Rule::unique('products', 'slug')->ignore($product) : 'unique:products,slug'],
            'sku' => ['nullable', 'string', 'max:100', $product ? Rule::unique('products', 'sku')->ignore($product) : 'unique:products,sku'],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'requires_advance_payment' => ['nullable', 'boolean'],
        ]);
    }
}
