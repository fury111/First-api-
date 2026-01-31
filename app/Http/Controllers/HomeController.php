<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\PromoBanner;
use App\Models\FlashSale;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Carousel Products - Get latest products for carousel
        $carouselProducts = Product::with('category')
            ->latest()
            ->limit(3)
            ->get();

        // Featured Products - Get latest products
        $featuredProducts = Product::with('category')
            ->limit(4)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'category' => $product->category->name ?? 'Uncategorized',
                    'image' => $product->image_path,
                    'slug' => $product->slug,
                    'stock' => $product->stock_quantity,
                    'sale' => false,
                    'old_price' => null
                ];
            })
            ->toArray();

        // Best Sellers - Random products
        $bestSellers = Product::with('category')
            ->orderByRaw('RAND()')
            ->limit(4)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'category' => $product->category->name ?? 'Uncategorized',
                    'image' => $product->image_path,
                    'slug' => $product->slug,
                    'stock' => $product->stock_quantity,
                    'sale' => false,
                    'old_price' => null
                ];
            })
            ->toArray();

        // On Sale Products - Fetch from ItemDiscount
        $onSale = \App\Models\ItemDiscount::with('product.category')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->limit(4)
            ->get()
            ->map(function ($discount) {
                $product = $discount->product;
                $oldPrice = 0;
                if ($discount->discount_type === 'percentage') {
                    // Avoid division by zero
                    $factor = (1 - ($discount->discount_amount / 100));
                    $oldPrice = $factor > 0 ? $product->price / $factor : $product->price;
                } else {
                    $oldPrice = $product->price + $discount->discount_amount;
                }

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'category' => $product->category->name ?? 'Uncategorized',
                    'image' => $product->image_path,
                    'slug' => $product->slug,
                    'stock' => $product->stock_quantity,
                    'sale' => true,
                    'old_price' => $oldPrice
                ];
            })
            ->toArray();

        // If no discounts, fallback to random (optional, but requested behavior implies we want real discounts)
        if (empty($onSale)) {
            $onSale = Product::with('category')
                ->orderByRaw('RAND()')
                ->limit(4)
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'category' => $product->category->name ?? 'Uncategorized',
                        'image' => $product->image_path,
                        'slug' => $product->slug,
                        'stock' => $product->stock_quantity,
                        'sale' => false,
                        'old_price' => null
                    ];
                })
                ->toArray();
        }

        // Categories
        $categories = Category::all();
        $banners = PromoBanner::where('is_active', true)->get();

        return view('user.home', compact(
            'carouselProducts',
            'featuredProducts',
            'bestSellers',
            'onSale',
            'categories',
            'banners'
        ));
    }

    public function deals()
    {
        $deals = \App\Models\ItemDiscount::with('product.category')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->paginate(12);

        // Transform pagination collection
        $deals->getCollection()->transform(function ($discount) {
            $product = $discount->product;
            $oldPrice = 0;
            if ($discount->discount_type === 'percentage') {
                $factor = (1 - ($discount->discount_amount / 100));
                $oldPrice = $factor > 0 ? $product->price / $factor : $product->price;
            } else {
                $oldPrice = $product->price + $discount->discount_amount;
            }

            // Attach formatted data to product or a custom structure
            $product->old_price = $oldPrice;
            $product->discount_amount_display = $discount->discount_type === 'percentage'
                ? round($discount->discount_amount) . '%'
                : '$' . number_format($discount->discount_amount, 2);

            return $product;
        });

        return view('user.deals', compact('deals'));
    }
}