<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    //main website view
    public function Index()
    {
        $maincategory = DB::table('categories')->limit(9)->get();
        $category_scroll = DB::table('categories')->get();
        $shop_product = DB::table('products')->orderBy('id', 'DESC')->where('status', 1)->limit(15)->get();
        $popular_product = DB::table('products')->orderBy('product_views', 'DESC')->where('status', 1)->limit(8)->get();

        $features_sale = DB::table('products')->where('status', 1)->where('features_sale', 1)->where('seller_id', '=', null)->orderBy('id', 'DESC')->limit(16)->get();

        $seller_product = Product::where('admin_id', '=', null)->get();

        $sellers = Product::where('admin_id', '=', null)->orderBy('id', 'ASC')->get();

        $campaign_one = DB::table('campaign_ones')->where('status', 1)->orderBy('id', 'DESC')->first();
        $campaign_two = DB::table('campaign_twos')->where('status', 1)->orderBy('id', 'DESC')->first();
        $campaign_three = DB::table('campaign_threes')->where('status', 1)->orderBy('id', 'DESC')->first();
        $campaign_four = DB::table('campaign_fours')->where('status', 1)->orderBy('id', 'DESC')->first();
        $flash_sale = DB::table('flash_sales')->where('status', 1)->orderBy('id', 'DESC')->first();
        $random_product = DB::table('products')->where('status', 1)->inRandomOrder()->limit(18)->get();
        $brands = DB::table('brands')->where('front_page', 1)->limit(24)->get();
        $home_category = DB::table('categories')->where('status', 1)->orderBy('category_name', 'ASC')->get();
        $banner_ads = DB::table('banner_ads')->limit(3)->get();
        $portrait = DB::table('portraits')->where('status', 1)->limit(6)->get();
        $left_hero_slider = DB::table('left_hero_slider')->where('status', 1)->limit(6)->get();
        $right_hero_slider = DB::table('right_hero_slider')->where('status', 1)->limit(6)->get();
        $main_hero = DB::table('main_hero')->where('status', 1)->limit(6)->get();
        $left_right_hero_ads = DB::table('left_right_hero_ads')->latest()->first();
        $settings = DB::table('websettings')->latest()->first();

        return view('customer.customer_master', compact('maincategory', 'category_scroll', 'shop_product', 'popular_product', 'features_sale', 'seller_product', 'campaign_one', 'campaign_two', 'campaign_three', 'campaign_four', 'flash_sale', 'random_product', 'brands', 'home_category', 'banner_ads', 'portrait', 'left_hero_slider', 'right_hero_slider', 'main_hero', 'left_right_hero_ads', 'settings', 'sellers'));
    }

    //Product details
    public function ProductDetails($slug)
    {
        $product = Product::where('slug', $slug)->first();
        Product::where('slug', $slug)->increment('product_views');

        $similar_product = DB::table('products')->where('subcategory_id', $product->subcategory_id)->orderBy('id', 'DESC')->take(10)->get();
        $review = Review::where('product_id', $product->id)->orderBy('id', 'DESC')->take(6)->get();

        // Rating review count
        $averageRating = $review->avg('rating');
        $totalRatings = $review->count();
        $totalReviews = $review->whereNotNull('review')->count();
        $ratingDistribution = Review::where('product_id', $product->id)->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->pluck('count', 'rating')
            ->toArray();
        for ($i = 1; $i <= 5; $i++) {
            if (!isset($ratingDistribution[$i])) {
                $ratingDistribution[$i] = 0;
            }
        }

        return view('customer.product.product_details', compact('product', 'similar_product', 'review', 'averageRating', 'totalRatings', 'totalReviews', 'ratingDistribution'));
    }

    //product view
    public function ProductViewAjax($id)
    {

        $product = Product::with('category', 'brand')->findOrFail($id);

        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }

    //seller product view
    public function SellerProductViewAjax($id)
    {

        $product = Product::with('category', 'brand')->findOrFail($id);

        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }

    //wish product view ajax use
    public function WishProductViewAjax($id)
    {

        $product = Product::with('category', 'brand')->findOrFail($id);

        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }

    //campaign one product view by ajax
    public function Camp1ProductViewAjax($id)
    {
        $product = DB::table('campaign_one_products')
            ->join('products', 'campaign_one_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_one_products.*')
            ->where('campaign_one_products.id', $id)
            ->first();
        // dd($product);
        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }

    //campaign two product view by ajax
    public function Camp2ProductViewAjax($id)
    {
        $product = DB::table('campaign_two_products')
            ->join('products', 'campaign_two_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_two_products.*')
            ->where('campaign_two_products.id', $id)
            ->first();
        // dd($product);
        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }

    //campaign two product view by ajax
    public function Camp3ProductViewAjax($id)
    {
        $product = DB::table('campaign_three_products')
            ->join('products', 'campaign_three_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_three_products.*')
            ->where('campaign_three_products.id', $id)
            ->first();
        // dd($product);
        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }
    //campaign four product view by ajax
    public function Camp4ProductViewAjax($id)
    {
        $product = DB::table('campaign_four_products')
            ->join('products', 'campaign_four_products.product_id', '=', 'products.id')
            ->select('products.*', 'campaign_four_products.*')
            ->where('campaign_four_products.id', $id)
            ->first();
        // dd($product);
        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }
    //flash sale product view by ajax
    public function FlashProductViewAjax($id)
    {
        $product = DB::table('flash_sale_products')
            ->join('products', 'flash_sale_products.product_id', '=', 'products.id')
            ->select('products.*', 'flash_sale_products.*')
            ->where('flash_sale_products.id', $id)
            ->first();
        // dd($product);
        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }

    //shop sale product view by ajax
    public function ShopProductViewAjax($id)
    {
        $product = DB::table('shop_sale_products')
            ->join('products', 'shop_sale_products.product_id', '=', 'products.id')
            ->select('products.*', 'shop_sale_products.*')
            ->where('shop_sale_products.id', $id)
            ->first();
        // dd($product);
        //multi images decode
        $imagesArray = json_decode($product->images, true);

        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

            'product' => $product,
            'images' => $imagesArray,
            'color' => $colorValues,
            'size' => $sizesValues,

        ));
    }

    // Campaign  one products
    public function CampaignOneProduct($id)
    {
        $products = DB::table('campaign_one_products')->leftJoin('products', 'campaign_one_products.product_id', 'products.id')
            ->select('products.*', 'campaign_one_products.*')
            ->where('campaign_one_products.campaign_id', $id)
            ->paginate(32);
        return view('customer.campaign_one.all_product', compact('products'));
    }

    // Campaign one product details
    public function CampaignOneProductDetails($slug)
    {
        $product = Product::where('slug', $slug)->first();
        //  Product::where('slug',$slug)->increment('product_views');
        $product_price = DB::table('campaign_one_products')->where('product_id', $product->id)->first();

        $related_product = DB::table('campaign_one_products')->leftJoin('products', 'campaign_one_products.product_id', 'products.id')
            ->select('products.*', 'campaign_one_products.*')
            ->inRandomOrder(12)->get();
        $review = Review::where('product_id', $product->id)->orderBy('id', 'DESC')->take(6)->get();
        return view('customer.campaign_one.product_details', compact('product', 'related_product', 'review', 'product_price'));

    }

    // Campaign two products
    public function CampaignTwoProduct($id)
    {
        $products = DB::table('campaign_two_products')->leftJoin('products', 'campaign_two_products.product_id', 'products.id')
            ->select('products.*', 'campaign_two_products.*')
            ->where('campaign_two_products.campaign_id', $id)
            ->paginate(32);
        return view('customer.campaign_two.all_product', compact('products'));
    }

    // Campaign Two product details
    public function CampaignTwoProductDetails($slug)
    {
        $product = Product::where('slug', $slug)->first();
        //  Product::where('slug',$slug)->increment('product_views');
        $product_price = DB::table('campaign_two_products')->where('product_id', $product->id)->first();
        $related_product = DB::table('campaign_two_products')->leftJoin('products', 'campaign_two_products.product_id', 'products.id')
            ->select('products.*', 'campaign_two_products.*')
            ->inRandomOrder(12)->get();
        $review = Review::where('product_id', $product->id)->orderBy('id', 'DESC')->take(6)->get();
        return view('customer.campaign_two.product_details', compact('product', 'related_product', 'review', 'product_price'));

    }
    // Campaign Three products
    public function CampaignThreeProduct($id)
    {
        $products = DB::table('campaign_three_products')->leftJoin('products', 'campaign_three_products.product_id', 'products.id')
            ->select('products.*', 'campaign_three_products.*')
            ->where('campaign_three_products.campaign_id', $id)
            ->paginate(32);
        return view('customer.campaign_three.all_product', compact('products'));
    }

    // Campaign one product details
    public function CampaignThreeProductDetails($slug)
    {
        $product = Product::where('slug', $slug)->first();
        //  Product::where('slug',$slug)->increment('product_views');
        $product_price = DB::table('campaign_three_products')->where('product_id', $product->id)->first();
        $related_product = DB::table('campaign_three_products')->leftJoin('products', 'campaign_three_products.product_id', 'products.id')
            ->select('products.*', 'campaign_three_products.*')
            ->inRandomOrder(12)->get();
        $review = Review::where('product_id', $product->id)->orderBy('id', 'DESC')->take(6)->get();
        return view('customer.campaign_three.product_details', compact('product', 'related_product', 'review', 'product_price'));

    }
    // Campaign Three products
    public function CampaignFourProduct($id)
    {
        $products = DB::table('campaign_four_products')->leftJoin('products', 'campaign_four_products.product_id', 'products.id')
            ->select('products.*', 'campaign_four_products.*')
            ->where('campaign_four_products.campaign_id', $id)
            ->paginate(32);
        return view('customer.campaign_four.all_product', compact('products'));
    }

    // Campaign one product details
    public function CampaignFourProductDetails($slug)
    {
        $product = Product::where('slug', $slug)->first();
        //  Product::where('slug',$slug)->increment('product_views');
        $product_price = DB::table('campaign_four_products')->where('product_id', $product->id)->first();
        $related_product = DB::table('campaign_four_products')->leftJoin('products', 'campaign_four_products.product_id', 'products.id')
            ->select('products.*', 'campaign_four_products.*')
            ->inRandomOrder(12)->get();
        $review = Review::where('product_id', $product->id)->orderBy('id', 'DESC')->take(6)->get();
        return view('customer.campaign_four.product_details', compact('product', 'related_product', 'review', 'product_price'));

    }

    // Flash Sale products
    public function FlashSaleProduct($id)
    {
        $products_flash = DB::table('flash_sale_products')->leftJoin('products', 'flash_sale_products.product_id', 'products.id')
            ->select('products.*', 'flash_sale_products.*')
            ->where('flash_sale_products.flash_id', $id)
            ->paginate(32);
        return view('customer.flash_sale.all_product', compact('products_flash'));
    }

    // Flash Sale product details
    public function FlashSaleProductDetails($slug)
    {
        $products_flash = Product::where('slug', $slug)->first();
        //  Product::where('slug',$slug)->increment('product_views');
        $product_price = DB::table('flash_sale_products')->where('product_id', $products_flash->id)->first();
        $related_product = DB::table('flash_sale_products')->leftJoin('products', 'flash_sale_products.product_id', 'products.id')
            ->select('products.*', 'flash_sale_products.*')
            ->inRandomOrder(12)->get();
        $review = Review::where('product_id', $products_flash->id)->orderBy('id', 'DESC')->take(6)->get();
        return view('customer.flash_sale.product_details', compact('products_flash', 'related_product', 'review', 'product_price'));

    }

    // Shop Sale products
    public function ShopSaleProduct($id)
    {
        $products_shop = DB::table('shop_sale_products')->leftJoin('products', 'shop_sale_products.product_id', 'products.id')
            ->select('products.*', 'shop_sale_products.*')
            ->where('shop_sale_products.shop_id', $id)
            ->paginate(32);
        return view('customer.shop_sale.all_product', compact('products_shop'));
    }

    // Shop Sale product details
    public function ShopSaleProductDetails($slug)
    {
        $products_shop = Product::where('slug', $slug)->first();
        //  Product::where('slug',$slug)->increment('product_views');
        $product_price = DB::table('shop_sale_products')->where('product_id', $products_shop->id)->first();
        $related_product = DB::table('shop_sale_products')->leftJoin('products', 'shop_sale_products.product_id', 'products.id')
            ->select('products.*', 'shop_sale_products.*')
            ->inRandomOrder(12)->get();
        $review = Review::where('product_id', $products_shop->id)->orderBy('id', 'DESC')->take(6)->get();
        return view('customer.shop_sale.product_details', compact('products_shop', 'related_product', 'review', 'product_price'));

    }

    public function PopularProductAll()
    {
        $all_popular_product = DB::table('products')->where('status', 1)->get();

        return view('customer.all_view.popular_all_product', compact('all_popular_product'));

    }

    public function RandomProductAll()
    {
        $all_random_product = DB::table('products')->where('status', 1)->get();

        return view('customer.all_view.random_all_product', compact('all_random_product'));

    }

    public function FeaturedProductAll()
    {
        $all_featured_product = DB::table('products')->where('status', 1)->where('features_sale', 1)->orderBy('id', 'DESC')->get();

        return view('customer.all_view.featured_all_product', compact('all_featured_product'));

    }
    public function SellersProductAll()
    {
        $all_sellers_product = Product::where('admin_id', '=', null)->get();

        return view('customer.all_view.seller_all_product', compact('all_sellers_product'));

    }

    public function AllCategory()
    {

        $all_category = DB::table('categories')->get();

        return view('customer.all_view.all_category', compact('all_category'));

    }
    public function AllSellerView()
    {

        $sellers = Product::where('admin_id', '=', null)->orderBy('id', 'ASC')->get();

        return view('customer.all_view.all_seller', compact('sellers'));

    }
    public function SellerWiseProduct($id)
    {

        $sellerwise = Product::where('admin_id', '=', null)->where('seller_id', $id)->get();

        return view('customer.all_view.sellerwise_product', compact('sellerwise'));

    }

    public function BrandAll()
    {
        $all_brand = DB::table('brands')->get();

        return view('customer.all_view.brand_view', compact('all_brand'));

    }
    public function CategoryProductView($slug)
    {

        $categorywise = DB::table('categories')->where('category_slug', $slug)->first();
        $category_products = DB::table('products')->where('category_id', $categorywise->id)->get();

        return view('customer.all_view.category_product_view', compact('categorywise', 'category_products'));

    }

    public function PriceRange(Request $request)
    {
        $category_products = DB::table('products')->whereBetween('selling_price', [$request->left_value, $request->right_value])->get();
        return view('customer.all_view.category_left_sidebar', compact('category_products'))->render();
    }
    public function ShortBy(Request $request)
    {
        if ($request->sort_by == 'lowest_price') {
            $category_products = DB::table('products')->orderBy('selling_price', 'asc')->get();
        }
        if ($request->sort_by == 'highest_price') {
            $category_products = DB::table('products')->orderBy('selling_price', 'desc')->get();
        }

        return view('customer.all_view.category_product_view', compact('category_products'))->render();

    }

    public function CategoryLeftSidebar()
    {
        $catwise = DB::table('categories')->get();
        return view('customer.all_view.category_left_sidebar', compact('catwise'));
    }
    public function ChildCategoryLeftSidebar()
    {
        $childcatwise = DB::table('childcategories')->get();
        return view('customer.all_view.childcategory_left_sidebar', compact('childcatwise'));
    }
    public function ProductBySize($size)
    {
        $bysize = DB::table('products')->with('sizes')->get();

        return view('customer.all_view.product_by_size', compact('bysize'));
    }

    public function BrandProductView($slug)
    {
        $brandwise = DB::table('brands')->where('brand_slug', $slug)->first();
        $brand_products = DB::table('products')->where('brand_id', $brandwise->id)->get();

        return view('customer.all_view.brands_product_view', compact('brandwise', 'brand_products'));

    }
    public function ChildProductView($slug)
    {
        $childwise = DB::table('childcategories')->where('childcategory_slug', $slug)->first();
        $child_products = DB::table('products')->where('childcategory_id', $childwise->id)->get();

        return view('customer.all_view.child_product_view', compact('childwise', 'child_products'));

    }

    //page view method
    public function ViewPolicy($policy_slug)
    {
        $policyview = DB::table('policy')->where('policy_slug', $policy_slug)->first();
        return view('customer.all_view.policy_page', compact('policyview'));
    }

    //product search
    public function ProductSearch(Request $request)
    {

        $request->validate(['search' => "required"]);

        $item = $request->search;
        $products = Product::where('name', 'LIKE', "%$item%")->get();
        return view('customer.all_view.search', compact('products', 'item'));

    }

    //search product
    public function SearchProduct(Request $request)
    {

        $request->validate(['search' => "required"]);

        $item = $request->search;
        $products = Product::where('name', 'LIKE', "%$item%")->select('name', 'slug', 'thumbnail', 'selling_price', 'discount_price', 'id')->limit(6)->get();

        return view('customer.all_view.search_product', compact('products'));

    }

    //order tracking page
    public function OrderTracking()
    {
        return view('customer.all_view.order_tracking');
    }

    //check orer
    public function OrderChecking(Request $request)
    {
        $check = DB::table('orders')->where('order_id', $request->order_id)->first();
        if ($check) {
            $order = DB::table('orders')->where('order_id', $request->order_id)->first();
            $order_checking = DB::table('order_details')->where('order_id', $order->id)->get();
            return view('customer.all_view.order_checking', compact('order', 'order_checking'));
        } else {

            return redirect()->back()->with('error', 'Invalid OrderID! Try again!');
        }
    }

    public function Newsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->email;
        $check = DB::table('newsletters')->where('email', $email)->first();
        if ($check) {
            return redirect()->back()->with('error', 'Email Already Exist!');

        } else {
            $data = array();
            $data['email'] = $request->email;
            $data['created_at'] = Carbon::now('Asia/Dhaka')->format('Y-m-d H:i:s');

            DB::table('newsletters')->insert($data);
            return redirect()->back()->with('success', 'Thanks for subscribe!');
        }

    }
}
