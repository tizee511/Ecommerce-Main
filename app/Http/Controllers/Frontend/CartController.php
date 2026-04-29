<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Adverisement;
use App\Models\Product;
use App\Models\ProductVariantItem;
use Cart;
use Darryldecode\Cart\Cart as CartCart;
// use Darryldecode\Cart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
   

    // عرض صفحة تفاصيل السلة
    public function cartDetails()
    {
        // جلب محتويات السلة
        $cartItems = Cart::getContent();


        // التحقق مما إذا كانت السلة فارغة
        if($cartItems->isEmpty()){
            Session::forget('coupon'); // نسيان القسيمة من الجلسة
            toastr('يرجى إضافة بعض المنتجات إلى سلة التسوق الخاصة بك لعرض صفحة سلة التسوق تحذير عربة التسوق فارغة!','warning');
            return redirect()->route('home'); // إعادة التوجيه إلى الصفحة الرئيسية
        }

 
        return view('frontend.pages.cart-detail', compact('cartItems',));
    }
    

    // اضافة منتج للسلة
    public function addToCart(Request $request)
    {
        // التحقق من وجود المنتج
        $product = Product::findOrFail($request->product_id);
    
        // التحقق من كمية المنتج
        if ($product->qty === 0) {
            return response(['status' => 'error', 'message' => 'نفذ مخزون المنتج']);
        } elseif ($product->qty < $request->qty) {
            return response(['status' => 'error', 'message' => 'الكمية غير متوفرة في المخزون']);
        }
    
        // جمع بيانات المتغيرات (variants) إذا كانت موجودة
        $variants = [];
        $variantTotalAmount = 0;
        if ($request->has('variants_items')) {
            foreach ($request->variants_items as $item_id) {
                $variantItem = ProductVariantItem::find($item_id);
                if (!$variantItem) {
                    return response(['status' => 'error', 'message' => 'عنصر المتغير غير صالح']);
                }
                $variants[$variantItem->productVariant->name]['name'] = $variantItem->name;
                $variants[$variantItem->productVariant->name]['price'] = $variantItem->price;
                $variantTotalAmount += $variantItem->price;
            }
        }
    
        // التحقق من الخصم على المنتج
        $productPrice = checkDiscount($product) ? $product->offer_price : $product->price;


        $cartData = [
            'id' => $product->id, // ID المنتج
            'name' => $product->name, // اسم المنتج
            'quantity' => $request->qty, // الكمية (تم تغيير المفتاح إلى quantity)
            'price' => $productPrice + $variantTotalAmount, // السعر الإجمالي (سعر المنتج + سعر المتغيرات)
            'weight' => 10, // الوزن (يمكن تعديله حسب الحاجة)
            'attributes' => [ // تم تعديل المفتاح من options إلى attributes
                'variants' => $variants, // بيانات المتغيرات
                'variants_total' => $variantTotalAmount, // السعر الإجمالي للمتغيرات
                'image' => $product->thumb_image, // صورة المنتج
                'slug' => $product->slug, // الرابط الثابت للمنتج
            ],
        ];
        
        // إضافة المنتج إلى السلة باستخدام مكتبة Darryldecode\Cart
        Cart::add($cartData);
        
    
        // إرجاع استجابة نجاح
        return response(['status' => 'success', 'message' => 'تمت إضافة المنتج إلى السلة بنجاح!']);
    }






    // تحديث كمية المنتج
    public function updateProductQty(Request $request)
    {
        try {
            $item = Cart::get($request->id);
            if (!$item) {
                return response(['status' => 'error', 'message' => 'المنتج غير موجود في السلة']);
            }
    
            $productId = $item->id;
            $product = Product::findOrFail($productId);
    
            // التحقق من كمية المنتج
            if ($product->qty === 0) {
                return response(['status' => 'error', 'message' => 'المنتج غير متوفر في المخزون']);
            } elseif ($product->qty < $request->quantity) {
                return response(['status' => 'error', 'message' => 'الكمية غير متوفرة في المخزون']);
            }
    
            Cart::update($request->id, array(
                'quantity' => array(
                    'relative' => false,
                    'value' => $request->quantity
                ),
            ));
    
            $productTotal = $this->getProductTotal($request->id);
            return response(['status' => 'success', 'message' => 'تم تحديث كمية المنتج!', 'product_total' => $productTotal]);
        } catch (\Exception $e) {
            return response(['status' => 'error', 'message' => 'حدث خطأ أثناء تحديث الكمية: ' . $e->getMessage()]);
        }
    }



    public function cartTotal()
    {
        $total = 0;
        $cartItems = Cart::getContent();
        
        foreach ($cartItems as $item) {
            $total += $this->getProductTotal($item->id);
        }
    
        return $total;
    }
    


    



    // حساب الإجمالي الكلي للمنتج مع المتغيرات
    public function getProductTotal($id)
    {
        $product = Cart::get($id);
        $total = ($product->price + $product->attributes->variants_total) * $product->quantity;
        return $total;
    }
    



    // حذف كل المنتجات من السلة
    public function clearCart()
    {
        Cart::clear();
        return response(['status' => 'success', 'message' => 'تم حذف كل المنتجات الي في السلة بنجاح!']);
    }

    


    //    حذف منتج محدد من السلة
    public function removeProduct($id)
    {
        Cart::remove($id);
        toastr('تم حذف المنتج من السلة!', 'success', );
        return redirect()->back();
    }


    // حذف منتج من القائمة الجانبية
    public function removeSidebarProduct(Request $request)
    {   
        Cart::remove($request->id);
        return response(['status' => 'success', 'message' => 'تم حذف المنتج   بنجاح !']);
    }
    
    // تحديث عدد المنتجات في ايقونة السلة
    public function getCartCount()
    {
        return Cart::getTotalQuantity();
    }



    public function getCartProducts()
    {
        return response()->json(Cart::getContent());
    }
    




    public function couponCalculation()
    {
        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $subTotal = getCartTotal(); // استخدام الدالة المحسوبة للحصول على الإجمالي الفرعي للسلة
            if ($coupon['discount_type'] === 'amount') {
                $total = max(0, $subTotal - $coupon['discount']);
                return response(['status' => 'success', 'cart_total' => $total, 'discount' => $coupon['discount']]);
            } elseif ($coupon['discount_type'] === 'percent') {
                $discount = ($subTotal * $coupon['discount'] / 100);
                $total = $subTotal - $discount;
                return response(['status' => 'success', 'cart_total' => $total, 'discount' => $discount]);
            }
        } else {
            $total = getCartTotal(); // استخدام الدالة المحسوبة للحصول على الإجمالي الكلي للسلة
            return response(['status' => 'success', 'cart_total' => $total, 'discount' => 0]);
        }
    }

    

}

