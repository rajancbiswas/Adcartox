<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Carbon\Carbon;
use Cart;
use DB;
use Illuminate\Http\Request;
use Session;

class CartController extends Controller
{

    //add to cart
    public function AddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = Product::findOrFail($id);

        if ($product->discount_price == null) {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->selling_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],

            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        } else {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->discount_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],
            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        }

    }

    //seller product add to cart
    public function SellerAddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = Product::findOrFail($id);

        if ($product->discount_price == null) {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->selling_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],

            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        } else {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->discount_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],
            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        }

    }

    //add to cart in product details
    public function addToCartDetails(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = Product::findOrFail($id);

        if ($product->discount_price == null) {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->selling_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],

            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        } else {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->discount_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],
            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        }

    }

    //add to mini cart
    public function AddMiniCart()
    {

        $carts = Cart::content();
        $cartQty = Cart::count();
        $cartQty1 = Cart::count();
        $cartTotal = Cart::total();

        return response()->json(array(
            'carts' => $carts,
            'cartQty' => $cartQty,
            'cartQty1' => $cartQty1,
            'cartTotal' => $cartTotal,

        ));
    }

    //mini cart to remove item
    public function RemoveMiniCart($rowId)
    {
        Cart::remove($rowId);
        return response()->json(['success' => 'Product Remove From Cart']);

    }

    //wishcart to add to cart
    public function wishAddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = Product::findOrFail($id);

        if ($product->discount_price == null) {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->selling_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],

            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        } else {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->discount_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],
            ]);

            return response()->json(['success' => 'Successfully Wish Item Added To Cart']);

        }

    }

    //compare to add to cart
    public function CompareAddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = Product::findOrFail($id);

        if ($product->discount_price == null) {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->selling_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],

            ]);

            return response()->json(['success' => 'Successfully Added on Your Cart']);

        } else {

            Cart::add([

                'id' => $id,
                'name' => $request->product_name,
                'qty' => $request->quantity,
                'price' => $product->discount_price,
                'weight' => 1,
                'options' => [
                    'color' => $request->color,
                    'size' => $request->size,
                    'thumbnail' => $product->thumbnail,
                    'seller' => $request->seller,

                ],
            ]);

            return response()->json(['success' => 'Successfully Wish Item Added To Cart']);

        }

    }

    //campaign one product add to cart
    public function Camp1AddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = DB::table('campaign_one_products')
            ->join('products', 'campaign_one_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_one_products.*')
            ->where('campaign_one_products.id', $id)
            ->first();

        Cart::add([

            'id' => $id,
            'name' => $request->product_name,
            'qty' => $request->quantity,
            'price' => $product->price,
            'weight' => 1,
            'options' => [
                'color' => $request->color,
                'size' => $request->size,
                'thumbnail' => $product->thumbnail,
                'seller' => $request->seller,

            ],

        ]);

        return response()->json(['success' => 'Successfully Added on Your Cart']);

    }

    //campaign two product add to cart
    public function Camp2AddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = DB::table('campaign_two_products')
            ->join('products', 'campaign_two_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_two_products.*')
            ->where('campaign_two_products.id', $id)
            ->first();

        Cart::add([

            'id' => $id,
            'name' => $request->product_name,
            'qty' => $request->quantity,
            'price' => $product->price,
            'weight' => 1,
            'options' => [
                'color' => $request->color,
                'size' => $request->size,
                'thumbnail' => $product->thumbnail,
                'seller' => $request->seller,

            ],

        ]);

        return response()->json(['success' => 'Successfully Added on Your Cart']);

    }

    //campaign three product add to cart
    public function Camp3AddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = DB::table('campaign_three_products')
            ->join('products', 'campaign_three_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_three_products.*')
            ->where('campaign_three_products.id', $id)
            ->first();

        Cart::add([

            'id' => $id,
            'name' => $request->product_name,
            'qty' => $request->quantity,
            'price' => $product->price,
            'weight' => 1,
            'options' => [
                'color' => $request->color,
                'size' => $request->size,
                'thumbnail' => $product->thumbnail,
                'seller' => $request->seller,

            ],

        ]);

        return response()->json(['success' => 'Successfully Added on Your Cart']);

    }

    //campaign four product add to cart
    public function Camp4AddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = DB::table('campaign_four_products')
            ->join('products', 'campaign_four_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_four_products.*')
            ->where('campaign_four_products.id', $id)
            ->first();

        Cart::add([

            'id' => $id,
            'name' => $request->product_name,
            'qty' => $request->quantity,
            'price' => $product->price,
            'weight' => 1,
            'options' => [
                'color' => $request->color,
                'size' => $request->size,
                'thumbnail' => $product->thumbnail,
                'seller' => $request->seller,

            ],

        ]);

        return response()->json(['success' => 'Successfully Added on Your Cart']);

    }

    //flash sale product add to cart
    public function FlashAddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = DB::table('flash_sale_products')
            ->join('products', 'flash_sale_products.product_id', '=', 'products.id')
            ->select('products.*', 'flash_sale_products.*')
            ->where('flash_sale_products.id', $id)
            ->first();

        Cart::add([

            'id' => $id,
            'name' => $request->product_name,
            'qty' => $request->quantity,
            'price' => $product->price,
            'weight' => 1,
            'options' => [
                'color' => $request->color,
                'size' => $request->size,
                'thumbnail' => $product->thumbnail,
                'seller' => $request->seller,

            ],

        ]);

        return response()->json(['success' => 'Successfully Added on Your Cart']);

    }
    //shop sale product add to cart
    public function ShopAddToCart(Request $request, $id)
    {

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $product = DB::table('shop_sale_products')
            ->join('products', 'shop_sale_products.product_id', '=', 'products.id')
            ->select('products.*', 'shop_sale_products.*')
            ->where('shop_sale_products.id', $id)
            ->first();

        Cart::add([

            'id' => $id,
            'name' => $request->product_name,
            'qty' => $request->quantity,
            'price' => $product->price,
            'weight' => 1,
            'options' => [
                'color' => $request->color,
                'size' => $request->size,
                'thumbnail' => $product->thumbnail,
                'seller' => $request->seller,

            ],

        ]);

        return response()->json(['success' => 'Successfully Added on Your Cart']);

    }

    //campaign one product details add to cart
    public function camp1AddToCartDetails(Request $request, $id)
    {
        if (Session::has('coupon')) {
            Session::forget('coupon');
        }
        //$product = Product::where('slug', $slug)->first(); why wrong??
        $product = Product::where('id', $id)->first();
        //  Product::where('slug',$slug)->increment('product_views');
        $product_price = DB::table('campaign_one_products')->where('product_id', $product->id)->first();
        $product = DB::table('campaign_one_products')
            ->join('products', 'campaign_one_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_one_products.*')
            ->where('campaign_one_products.id', $id)
            ->first();

        Cart::add([
            'id' => $id,
            'name' => $request->product_name,
            'qty' => $request->quantity,
            'price' => $product->price,
            'weight' => 1,
            'options' => [
                'color' => $request->color,
                'size' => $request->size,
                'thumbnail' => $product->thumbnail,
            ],
        ]);

        return response()->json(['success' => 'Successfully Added to Your Cart']);
    }

    //cart view
    public function MyCart()
    {

        return view('customer.cart.cart');

    }

    public function GetCartProduct()
    {

        $carts = Cart::content();
        $cartQty = Cart::count();
        $cartTotal = Cart::total();

        return response()->json(array(
            'carts' => $carts,
            'cartQty' => $cartQty,
            'cartTotal' => $cartTotal,

        ));

    }

    //cart item remove
    public function CartRemove($rowId)
    {
        Cart::remove($rowId);

        if (Session::has('coupon')) {
            $coupon_code = Session::get('coupon')['coupon_code'];
            $coupon = DB::table('coupons')->where('coupon_code', $coupon_code)->first();

            Session::put('coupon', [
                'coupon_code' => $coupon->coupon_code,
                'coupon_amount' => $coupon->coupon_amount,
                'discount_amount' => round(Cart::total() * $coupon->coupon_amount / 100),
                'total_amount' => round(Cart::total() - Cart::total() * $coupon->coupon_amount / 100),
            ]);
        }

        return response()->json(['success' => 'Successfully Remove From Cart']);

    }

    //cart decrement
    public function CartDecrement($rowId)
    {

        $row = Cart::get($rowId);
        Cart::update($rowId, $row->qty - 1);

        if (Session::has('coupon')) {
            $coupon_code = Session::get('coupon')['coupon_code'];
            $coupon = DB::table('coupons')->where('coupon_code', $coupon_code)->first();

            Session::put('coupon', [
                'coupon_code' => $coupon->coupon_code,
                'coupon_amount' => $coupon->coupon_amount,
                'discount_amount' => round(Cart::total() * $coupon->coupon_amount / 100),
                'total_amount' => round(Cart::total() - Cart::total() * $coupon->coupon_amount / 100),
            ]);
        }

        return response()->json('Decrement');

    }

    //cart increment
    public function CartIncrement($rowId)
    {

        $row = Cart::get($rowId);
        Cart::update($rowId, $row->qty + 1);

        if (Session::has('coupon')) {
            $coupon_code = Session::get('coupon')['coupon_code'];
            $coupon = DB::table('coupons')->where('coupon_code', $coupon_code)->first();

            Session::put('coupon', [
                'coupon_code' => $coupon->coupon_code,
                'coupon_amount' => $coupon->coupon_amount,
                'discount_amount' => round(Cart::total() * $coupon->coupon_amount / 100),
                'total_amount' => round(Cart::total() - Cart::total() * $coupon->coupon_amount / 100),
            ]);
        }

        return response()->json('Increment');

    }

    //cart empty
    public function EmptyCart()
    {
        Cart::destroy();
        return redirect()->back()->with('success', 'Empty Cart!');

    }

    // Coupon apply from customer
    public function CouponApply(Request $request)
    {
        $coupon = DB::table('coupons')
            ->where('coupon_code', $request->coupon_code)
            ->where('valid_date', '>=', Carbon::now()->format('Y-m-d'))
            ->first();

        if ($coupon) {
            // Calculate coupon-related values
            $couponAmount = is_numeric($coupon->coupon_amount) ? (float) $coupon->coupon_amount : 0;

            // Remove commas and convert subtotal to a float
            $cartTotal = (float) str_replace(',', '', Cart::total());

            // Check if $couponAmount is numeric
            if (!is_numeric($couponAmount)) {
                return response()->json(['error' => 'Invalid numeric value for coupon amount']);
            }

            // Check if Cart::total() is numeric
            if (!is_numeric($cartTotal)) {
                return response()->json(['error' => 'Invalid numeric value for cart total']);
            }

            // Perform calculation only if all values are numeric
            $discountAmount = round($cartTotal * $couponAmount / 100);
            $totalAmount = round($cartTotal - $discountAmount);

            Session::put('coupon', [
                'coupon_code' => $coupon->coupon_code,
                'coupon_amount' => $couponAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ]);

            return response()->json([
                'validity' => true,
                'success' => 'Coupon Applied Successfully',
            ]);
        } else {
            return response()->json(['error' => 'Invalid Coupon']);
        }
    }

    // Coupon calculation
    public function CouponCalculation()
    {
        if (Session::has('coupon')) {
            $coupon = session()->get('coupon');

            // Extracting numeric values from session
            $couponAmount = is_numeric($coupon['coupon_amount']) ? (float) $coupon['coupon_amount'] : 0;
            $discountAmount = is_numeric($coupon['discount_amount']) ? (float) $coupon['discount_amount'] : 0;
            $totalAmount = is_numeric($coupon['total_amount']) ? (float) $coupon['total_amount'] : 0;

            return response()->json([
                'subtotal' => Cart::total(),
                'coupon_code' => $coupon['coupon_code'],
                'coupon_amount' => $couponAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ]);
        } else {
            return response()->json([
                'total' => Cart::total(),
            ]);
        }
    }

    // Coupon remove
    public function CouponRemove()
    {
        Session::forget('coupon');
        return response()->json(['success' => 'Coupon Remove Successfully']);
    }
}
