<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\FlashSale;
use App\Models\FlashSaleItem;
use App\Models\HomePageSetting;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class HomeController extends Controller
{


    public function index()
    {

        $sliders = Cache::rememberForever('sliders', function(){
            return Slider::where('status', 1)->orderBy('serial', 'asc')->get();
        });

        


        // $sliders = Slider::where('status', 1)->orderBy('serial', 'asc')->get();
        
        $flashSaleDate = FlashSale::first();
        $flashSaleItems = FlashSaleItem::where('show_at_home', 1)->where('status', 1)->pluck('product_id')->toArray();
        
        $popularCategory = HomePageSetting::where('key', 'popular_category_section')->first();
        // dd($popularCategory);

        $brands = Brand::where('status', 1)->where('is_featured', 1)->get();

        $recentBlogs = Blog::with(['category', 'user'])->where('status',1)->orderBy('id', 'DESC')->take(8)->get();


        return view('frontend.home.home', compact(
            
        'sliders',
        'flashSaleDate',
        'flashSaleItems',
        'brands',
        'recentBlogs',

        ));
    }




    function ShowProductModal(string $id)
    {
        $product = Product::findOrFail($id);
        $content = view('frontend.layouts.modal', compact('product'))->render();
 
        return Response::make($content, 200, ['Content-Type' => 'text/html']);
    }

    

    public function categoryPage()
    {
       $categories = Category::where('status',1)->paginate(20);
       return view('frontend.pages.category', compact('categories'));
    }

    

    public function categoryProductsPage(string $id)
    {

        $products = Product::where(['status' => 1, 'is_approved' => 1, 'category_id' => $id])->orderBy('id', 'DESC')->paginate(12);
        $categories = Category::where(['status' => 1])->get();
        $brands = Brand::where(['status' => 1])->get();
        return view('frontend.pages.category-product', compact('products', 'categories', 'brands'));

    }
}
