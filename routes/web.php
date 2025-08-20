<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\IndexController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CompareController;
use App\Http\Controllers\Customer\ShopController;
use App\Http\Controllers\ForgetPasswordController;


// -------------Customer Route---------------

Route::prefix('customer')->group(function () {

    Route::get('/login', [CustomerController::class, 'CustomerIndex'])->name('customer_login_form');
    Route::post('/login/owner', [CustomerController::class, 'CustomerLogin'])->name('customer.login');
    Route::get('/register', [CustomerController::class, 'CustomerRegister'])->name('customer.register');
    Route::post('/register/create', [CustomerController::class, 'CustomerRegisterCreate'])->name('customer.register.create');
    Route::get('/logout', [CustomerController::class, 'CustomerLogout'])->name('customer.logout')->middleware('customer');
    Route::get('/dashboard', [CustomerController::class, 'CustomerDashboard'])->name('customer.dashboard')->middleware('customer');

    Route::get('/dashboard/setting', [CustomerController::class, 'CustomerDashboardSetting'])->name('customer.dashboard.setting')->middleware('customer');
    Route::post('/dashboard/setting/update', [CustomerController::class, 'CustomerDashboardSettingUpdate'])->name('dashboard.setting.update')->middleware('customer');
    Route::get('/dashboard/password/change', [CustomerController::class, 'CustomerDashboardPasswordChange'])->name('dashboard.password.change')->middleware('customer');
    Route::post('/dashboard/password/update', [CustomerController::class, 'CustomerDashboardPasswordUpdate'])->name('dashboard.password.update')->middleware('customer');
    Route::get('/dashboard/order/history', [CustomerController::class, 'OrderHistory'])->name('order.history')->middleware('customer');
    Route::get('/view/order/{id}', [CustomerController::class, 'ViewOrder'])->name('view.order')->middleware('customer');
    Route::get('/dashboard/wishlist', [CustomerController::class, 'CustomerWishlist'])->name('customer.wishlist')->middleware('customer');
    Route::get('/dashboard/compare', [CustomerController::class, 'CustomerCompare'])->name('customer.compare')->middleware('customer');

    // ticket
    Route::get('/open/ticket', [CustomerController::class, 'Ticket'])->name('open.ticket')->middleware('customer');
    Route::get('/new/ticket', [CustomerController::class, 'NewTicket'])->name('new.ticket')->middleware('customer');
    Route::post('/store/ticket', [CustomerController::class, 'StoreTicket'])->name('store.ticket')->middleware('customer');
    Route::get('/show/ticket/{id}', [CustomerController::class, 'TicketShow'])->name('show.ticket')->middleware('customer');
    Route::post('/reply/ticket', [CustomerController::class, 'ReplyTicket'])->name('reply.ticket')->middleware('customer');



});


// Front Page
Route::get('/', [IndexController::class, 'Index'])->name('customer.ecommerce');

//admin product
Route::get('/product-details/{slug}', [IndexController::class, 'ProductDetails'])->name('product.details');
Route::get('/product-quick-view/{id}', [IndexController::class, 'ProductQuickView']);


//campagin one
Route::get('/campaign-one/products/{id}', [IndexController::class, 'CampaignOneProduct'])->name('campaign.one.product');
Route::get('/camapign-one-product-details/{id}', [IndexController::class, 'CampaignOneProductDetails'])->name('campaign.one.product.details');
//campagin two
Route::get('/campain-two/products/{id}', [IndexController::class, 'CampaignTwoProduct'])->name('campaign.two.product');
Route::get('/camapign-two-product-details/{slug}', [IndexController::class, 'CampaignTwoProductDetails'])->name('campaign.two.product.details');

//campagin three
Route::get('/campain-three/products/{id}', [IndexController::class, 'CampaignThreeProduct'])->name('campaign.three.product');
Route::get('/camapign-three-product-details/{slug}', [IndexController::class, 'CampaignThreeProductDetails'])->name('campaign.three.product.details');

//campagin four
Route::get('/campain-four/products/{id}', [IndexController::class, 'CampaignFourProduct'])->name('campaign.four.product');
Route::get('/camapign-four-product-details/{slug}', [IndexController::class, 'CampaignFourProductDetails'])->name('campaign.four.product.details');

//flash sale
Route::get('/flash-sale/products/{id}', [IndexController::class, 'FlashSaleProduct'])->name('flash.sale.product');
Route::get('/flash-sale-product-details/{slug}', [IndexController::class, 'FlashSaleProductDetails'])->name('flash.sale.product.details');
Route::get('/shop-sale/products/{id}', [IndexController::class, 'ShopSaleProduct'])->name('shop.sale.product');
Route::get('/shop-sale-product-details/{slug}', [IndexController::class, 'ShopSaleProductDetails'])->name('shop.sale.product.details');



//search proudct
Route::post('/search', [IndexController::class, 'ProductSearch'])->name('product.search');
Route::post('/search-product', [IndexController::class, 'SearchProduct']);

//NewsLetter
Route::post('/newsletter', [IndexController::class, 'Newsletter'])->name('newsletter.store');



//price-range
Route::get('/price/range/', [IndexController::class, 'PriceRange'])->name('price.range');
Route::get('/sort/by/', [IndexController::class, 'ShortBy'])->name('sort.by');

// all page load 
Route::get('/all/category/', [IndexController::class, 'AllCategory'])->name('all.category');
Route::get('/popular/product/all', [IndexController::class, 'PopularProductAll'])->name('popular.product.all');
Route::get('/random/product/all', [IndexController::class, 'RandomProductAll'])->name('random.product.all');
Route::get('/featured/product/all', [IndexController::class, 'FeaturedProductAll'])->name('featured.product.all');
Route::get('/sellers/product/all', [IndexController::class, 'SellersProductAll'])->name('sellers.product.all');
Route::get('/brand/all', [IndexController::class, 'BrandAll'])->name('brand.all');
Route::get('/category/{slug}', [IndexController::class, 'CategoryProductView'])->name('category.product.view');
Route::get('/category/left/sidebar', [IndexController::class, 'CategoryLeftSidebar']);
Route::get('/childcategory/left/sidebar', [IndexController::class, 'ChildCategoryLeftSidebar']);
Route::get('/products/by/size/{size}', [IndexController::class, 'ProductBySize'])->name('product.by.size');

Route::get('/brand/{slug}', [IndexController::class, 'BrandProductView'])->name('brand.product.view');

Route::get('/childcategory/{slug}', [IndexController::class, 'ChildProductView'])->name('child.product.view');
Route::get('/policy/view/{policy_slug}', [IndexController::class, 'ViewPolicy'])->name('view.policy');


Route::post('/review/write', [ReviewController::class, 'ReviewStore'])->name('review.store');


Route::get('/add/wishlist/{id}', [WishlistController::class, 'Wishlist'])->name('add.wishlist');
Route::get('/wishlist/item/', [WishlistController::class, 'WishlistItem'])->name('wishlist.item');

Route::get('/wishlist/remove/{id}', [WishlistController::class, 'WishlistRemoveItem'])->name('wishlist.remove');


// Order Tracking
Route::get('/order/tracking/', [IndexController::class, 'OrderTracking'])->name('order.tracking');
Route::post('/order/checking/', [IndexController::class, 'OrderChecking'])->name('order.checking')->middleware('customer');



// cart
Route::get('/cart-content', [CartController::class, 'getCartContent'])->name('cart.content')->middleware('customer');


Route::get('/all-cart', [CartController::class, 'AllCart'])->name('all.cart')->middleware('customer');
Route::post('/add/to/cart', [CartController::class, 'AddToCartQV'])->name('add.to.cart.quickview');
Route::post('/add/to/cart/modal/qv', [CartController::class, 'AddToCartModalQV'])->name('add.to.cart.modalqv');
Route::post('/add/to/cart/modal/sv', [CartController::class, 'AddToCartModalSV'])->name('add.to.cart.modalsv');
// view Modal and Add to Cart ajax
Route::get('/product/view/modal/{id}', [IndexController::class, 'ProductViewAjax']);
Route::post('/cart/data/store/{id}', [CartController::class, 'AddToCart'])->middleware('customer');
Route::post('/dcart/data/store/{id}', [CartController::class, 'addToCartDetails'])->middleware('customer');

// Get Data from mini Cart ajax
Route::get('/product/mini/cart/', [CartController::class, 'AddMiniCart'])->middleware('customer');
Route::get('/minicart/product/remove/{rowId}', [CartController::class, 'RemoveMiniCart'])->middleware('customer');

/// Add to Wishlist ajax
Route::post('/add-to-wishlist/{product_id}', [WishlistController::class, 'AddToWishList'])->middleware('customer');
Route::get('/wishlist', [WishlistController::class, 'AllWishlist'])->name('wishlist')->middleware('customer');
Route::get('/get-wishlist-product', [WishlistController::class, 'GetWishlistProduct'])->middleware('customer');
Route::get('/wishlist-remove/{id}', [WishlistController::class, 'WishlistRemove'])->middleware('customer');

//Wish view Modal and Add to Cart ajax
Route::get('/wish/product/view/modal/{id}', [IndexController::class, 'WishProductViewAjax']);
Route::post('/wish/cart/data/store/{id}', [CartController::class, 'WishAddToCart'])->middleware('customer');


//    Add to Compare Ajax
Route::post('/add-to-compare/{product_id}', [CompareController::class, 'AddToCompare'])->middleware('customer');
Route::get('/compare/remove/{id}', [CompareController::class, 'CompareRemoveItem'])->name('compare.remove')->middleware('customer');
Route::get('/get-compare-product', [CompareController::class, 'GetCompareProduct'])->middleware('customer');
Route::get('/compare/product/view/modal/{id}', [CompareController::class, 'CompareProductViewAjax']);
Route::post('/compare/cart/data/store/{id}', [CartController::class, 'CompareAddToCart'])->middleware('customer');

//campaign one
Route::get('/campaign/one/product/view/modal/{id}', [IndexController::class, 'Camp1ProductViewAjax']);
Route::post('/campaign/one/cart/data/store/{id}', [CartController::class, 'Camp1AddToCart'])->middleware('customer');
Route::post('/campaign/one/dcart/data/store/{id}', [CartController::class, 'Camp1addToCartDetails'])->middleware('customer');

//campaign two
Route::get('/campaign/two/product/view/modal/{id}', [IndexController::class, 'Camp2ProductViewAjax']);
Route::post('/campaign/two/cart/data/store/{id}', [CartController::class, 'Camp2AddToCart'])->middleware('customer');
//campaign three
Route::get('/campaign/three/product/view/modal/{id}', [IndexController::class, 'Camp3ProductViewAjax']);
Route::post('/campaign/three/cart/data/store/{id}', [CartController::class, 'Camp3AddToCart'])->middleware('customer');
//campaign four
Route::get('/campaign/four/product/view/modal/{id}', [IndexController::class, 'Camp4ProductViewAjax']);
Route::post('/campaign/four/cart/data/store/{id}', [CartController::class, 'Camp4AddToCart'])->middleware('customer');
//flash sale
Route::get('/flash/product/view/modal/{id}', [IndexController::class, 'FlashProductViewAjax']);
Route::post('/flash/product/cart/data/store/{id}', [CartController::class, 'FlashAddToCart'])->middleware('customer');
//shopsale
Route::get('/shop/product/view/modal/{id}', [IndexController::class, 'ShopProductViewAjax']);
Route::post('/shop/product/cart/data/store/{id}', [CartController::class, 'ShopAddToCart'])->middleware('customer');
//seller product view
Route::get('/seller/product/view/modal/{id}', [IndexController::class, 'SellerProductViewAjax']);
Route::post('/seller/product/cart/data/store/{id}', [CartController::class, 'SellerAddToCart'])->middleware('customer');
Route::post('/seller-add-to-wishlist/{product_id}', [WishlistController::class, 'SellerAddToWishList'])->middleware('customer');
Route::post('/seller-add-to-compare/{product_id}', [CompareController::class, 'SellerAddToCompare'])->middleware('customer');
//all seller
Route::get('/all/seller/', [IndexController::class, 'AllSellerView'])->name('all.seller.view');
Route::get('/seller/wise/product/{id}', [IndexController::class, 'SellerWiseProduct'])->name('seller.wise.product');




//    Cart Ajax
Route::get('/mycart', [CartController::class, 'MyCart'])->name('mycart')->middleware('customer');
Route::get('/get-cart-product', [CartController::class, 'GetCartProduct'])->middleware('customer');
Route::get('/cart-remove/{rowId}', [CartController::class, 'CartRemove'])->middleware('customer');
Route::get('/cart-decrement/{rowId}', [CartController::class, 'CartDecrement'])->middleware('customer');
Route::get('/cart-increment/{rowId}', [CartController::class, 'CartIncrement'])->middleware('customer');
Route::get('/cart/empty', [CartController::class, 'EmptyCart'])->name('cart.empty')->middleware('customer');


//    coupon Apply ajax
Route::post('/coupon-apply/', [CartController::class, 'CouponApply'])->middleware('customer');
Route::get('/coupon-calculation/', [CartController::class, 'CouponCalculation'])->middleware('customer');
Route::get('/coupon-remove/', [CartController::class, 'CouponRemove'])->middleware('customer');


//Shop 
Route::get('/shop', [ShopController::class, 'ShopPage'])->name('shop.page');
Route::post('/shop/filter', [ShopController::class, 'ShopFilter'])->name('shop.filter');


//stripe
Route::get('/stripe/payment/', [CheckoutController::class, 'StripePayment'])->name('stripe.payment')->middleware('customer');
Route::post('/stripe/order/', [CheckoutController::class, 'StripeOrder'])->name('stripe.order')->middleware('customer');

//    session clear
Route::get('/session/clear/', [CheckoutController::class, 'SessionClear'])->middleware('customer');



//paymemt process
Route::get('/payment/process', [CheckoutController::class, 'PaymentProcess'])->name('cart.payment.process')->middleware('customer');
//cart order
Route::post('/cart/orders/payment', [CheckoutController::class, 'OrdersPayment'])->name('cart.orders.payment')->middleware('customer');
Route::get('/get-shipping-amount', [CheckoutController::class, 'getShippingAmount'])->name('get.shipping.amount')->middleware('customer');

//confirmation
Route::get('/orders/confirmation', [CheckoutController::class, 'Confirmation'])->name('cart.confirmation')->middleware('customer');

Route::get('/blog/post', [ReviewController::class, 'BlogPost'])->name('blog.post');
Route::get('/blog/details/{slug}', [ReviewController::class, 'BlogDetails'])->name('blog.details');



//invoice
Route::get('/orders/invoice', [CheckoutController::class, 'InvoicePrint'])->name('invoice.print')->middleware('customer');

Route::get('/orders/invoice/download', [CheckoutController::class, 'InvoiceDownload'])->name('invoice.download.customer')->middleware('customer');

//success 
Route::post('/success', [CheckoutController::class, 'success'])->name('success')->middleware('customer');
Route::post('/fail', [CheckoutController::class, 'fail'])->name('fail')->middleware('customer');

//__payment gateway
Route::get('/success', function () {
    return redirect()->back();
})->name('cancel')->middleware('customer');





// -------------End Customer Route---------------

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// Forget password

Route::get('/forget-password', [ForgetPasswordController::class, 'ForgetPassword'])->name('forget.password');
Route::post('/forget-password', [ForgetPasswordController::class, 'ForgetPasswordPost'])->name('forget.password.post');
Route::get('/resets-password/{token}', [ForgetPasswordController::class, 'ResetPassword'])->name('resets.password');
Route::post('/resets-password', [ForgetPasswordController::class, 'ResetPasswordPost'])->name('resets.password.post');



require __DIR__ . '/auth.php';
