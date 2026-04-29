<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Adverisement;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class FrontendProductController extends Controller
{
    /** Show all products with filters */
    public function productsIndex(Request $request)
    {
        $query = Product::withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->with(['variants', 'category', 'productImageGalleries'])
            ->where(['status' => 1, 'is_approved' => 1]);

        // Filter by category
        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $query->where('category_id', $category->id);
        }

        // Filter by subcategory
        if ($request->has('subcategory')) {
            $subCategory = SubCategory::where('slug', $request->subcategory)->firstOrFail();
            $query->where('sub_category_id', $subCategory->id);
        }

        // Filter by brand
        if ($request->has('brand')) {
            $brand = Brand::where('slug', $request->brand)->firstOrFail();
            $query->where('brand_id', $brand->id);
        }

        // Filter by search keyword
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('long_description', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by price range
        if ($request->has('range')) {
            $price = explode(';', $request->range);
            $from  = $price[0] ?? 0;
            $to    = $price[1] ?? 99999;
            $query->where('price', '>=', $from)->where('price', '<=', $to);
        }

        $products   = $query->orderBy('id', 'DESC')->paginate(12);
        $categories = Category::where('status', 1)->get();
        $brands     = Brand::where('status', 1)->get();

        // Advertisement banner
        $productpage_banner_section = Adverisement::where('key', 'productpage_banner_section')->first();
        $productpage_banner_section = json_decode($productpage_banner_section?->value);

        return view('frontend.pages.product', compact('products', 'categories', 'brands', 'productpage_banner_section'));
    }

    /** Show product detail page */
    public function showProduct(string $slug)
    {
        $product = Product::with(['category', 'productImageGalleries', 'variants', 'brand'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->first();

        $reviews = ProductReview::where('product_id', $product->id)
            ->where('status', 1)
            ->paginate(10);

        return view('frontend.pages.product-detail', compact('product', 'reviews'));
    }
}
