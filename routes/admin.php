<?php

// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\ChildcategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\PickupPointController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PaymentsGatewayController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\ShippingChargesController;
use App\Http\Controllers\Admin\CampaignOneController;
use App\Http\Controllers\Admin\CampaignTwoController;
use App\Http\Controllers\Admin\CampaignThreeController;
use App\Http\Controllers\Admin\CampaignFourController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\ShopSaleController;
use App\Http\Controllers\Admin\BannerAdsController;
use App\Http\Controllers\Admin\PortraitController;
use App\Http\Controllers\Admin\LeftRightHeroAdsController;
use App\Http\Controllers\Admin\LeftHeroSliderController;
use App\Http\Controllers\Admin\MainHeroController;
use App\Http\Controllers\Admin\RightHeroSliderController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\ForgetPasswordController;


// -------------Admin Route---------------

Route::prefix('admin')->group(function () {


    // Admin Authentication 

    Route::get('/login', [AdminController::class, 'Index'])->name('login_form');
    Route::post('/login/owner', [AdminController::class, 'Login'])->name('admin.login');
    Route::get('/register', [AdminController::class, 'AdminRegister'])->name('admin.register');
    Route::post('/register/create', [AdminController::class, 'AdminRegisterCreate'])->name('admin.register.create');
    Route::get('/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout')->middleware('admin');
    Route::get('/dashboard', [AdminController::class, 'Dashboard'])->name('admin.dashboard')->middleware('admin');
    Route::get('/profile/view/', [AdminController::class, 'ProfileView'])->name('profile.view')->middleware('admin');
    Route::get('/profile/setting/', [AdminController::class, 'ProfileSetting'])->name('profile.setting')->middleware('admin');
    Route::post('/profile/setting/update', [AdminController::class, 'ProfileSettingUpdate'])->name('profile.setting.update')->middleware('admin');

    Route::get('/profile/password/change', [AdminController::class, 'ProfilePasswordChange'])->name('profile.password.change')->middleware('admin');
    Route::post('/profile/password/update', [AdminController::class, 'ProfilePasswordUpdate'])->name('profile.password.update')->middleware('admin');

    //----------End Admin Authentication 

});
// -------------End Admin Route---------------

//----------Category--------------- 
Route::prefix('category')->group(function () {

    Route::get('/', [CategoryController::class, 'Index'])->name('category.index')->middleware('admin');
    Route::post('/store', [CategoryController::class, 'Store'])->name('category.store')->middleware('admin');
    Route::get('/delete/{id}', [CategoryController::class, 'Destroy'])->name('category.delete')->middleware('admin');
    Route::get('/edit/{id}', [CategoryController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [CategoryController::class, 'Update'])->name('category.update')->middleware('admin');


});
//----------End Category--------------- 
//----------Subcategory--------------- 
Route::prefix('subcategory')->group(function () {

    Route::get('/', [SubcategoryController::class, 'Index'])->name('subcategory.index')->middleware('admin');
    Route::post('/store', [SubcategoryController::class, 'Store'])->name('subcategory.store')->middleware('admin');
    Route::get('/delete/{id}', [SubcategoryController::class, 'Destroy'])->name('subcategory.delete')->middleware('admin');
    Route::get('/edit/{id}', [SubcategoryController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [SubcategoryController::class, 'Update'])->name('subcategory.update')->middleware('admin');


});
//----------End Subcategory--------------- 

//----------Childcategory--------------- 
Route::prefix('childcategory')->group(function () {

    Route::get('/', [ChildcategoryController::class, 'Index'])->name('childcategory.index')->middleware('admin');
    Route::post('/store', [ChildcategoryController::class, 'Store'])->name('childcategory.store')->middleware('admin');
    Route::get('/delete/{id}', [ChildcategoryController::class, 'Destroy'])->name('childcategory.delete')->middleware('admin');
    Route::get('/edit/{id}', [ChildcategoryController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [ChildcategoryController::class, 'Update'])->name('childcategory.update')->middleware('admin');


});
//----------End Childcategory--------------- 


// Global Child Category
Route::get('/get-child-category/{id}', [ChildcategoryController::class, 'GetChildCategory'])->middleware('admin');

// Global Child Category


//----------Warehouse--------------- 
Route::prefix('warehouse')->group(function () {

    Route::get('/', [WarehouseController::class, 'Index'])->name('warehouse.index')->middleware('admin');
    Route::post('/store', [WarehouseController::class, 'Store'])->name('warehouse.store')->middleware('admin');
    Route::get('/delete/{id}', [WarehouseController::class, 'Destroy'])->name('warehouse.delete')->middleware('admin');
    Route::get('/edit/{id}', [WarehouseController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [WarehouseController::class, 'Update'])->name('warehouse.update')->middleware('admin');
});
//----------End Warehouse--------------- 
//----------Brand--------------- 
Route::prefix('brand')->group(function () {

    Route::get('/', [BrandController::class, 'Index'])->name('brand.index')->middleware('admin');
    Route::post('/store', [BrandController::class, 'Store'])->name('brand.store')->middleware('admin');
    Route::get('/delete/{id}', [BrandController::class, 'Destroy'])->name('brand.delete')->middleware('admin');
    Route::get('/edit/{id}', [BrandController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [BrandController::class, 'Update'])->name('brand.update')->middleware('admin');
});
//----------End Brand---------------


// ----------All Admin Order--------------
Route::prefix('orders')->group(function () {

    Route::get('/list', [OrdersController::class, 'Index'])->name('admin.orders.index')->middleware('admin');
    Route::get('/edit/{id}', [OrdersController::class, 'EditOrder'])->middleware('admin');
    Route::post('/update/order/status', [OrdersController::class, 'UpdateStatus'])->name('update.order.status')->middleware('admin');
    Route::get('/view/order/{id}', [OrdersController::class, 'ViewOrder'])->middleware('admin');
    Route::get('/print/{id}', [OrdersController::class, 'OrderPrint'])->name('order.print')->middleware('admin');
    Route::get('/down/load/{id}', [OrdersController::class, 'OrderDownload'])->name('order.download')->middleware('admin');
    Route::get('/delete/{id}', [OrdersController::class, 'delete'])->name('order.delete')->middleware('admin');
});
// ----------All Seller Order--------------
Route::prefix('seller-orders')->group(function () {

    Route::get('/list', [OrdersController::class, 'SellerIndex'])->name('seller.orders.index')->middleware('admin');
    Route::get('/edit/{id}', [OrdersController::class, 'SellerEditOrder'])->middleware('admin');
    Route::post('/update/order/status', [OrdersController::class, 'SellerUpdateStatus'])->name('all.seller.update.order.status')->middleware('admin');
    Route::get('/view/order/{id}', [OrdersController::class, 'SellerViewOrder'])->middleware('admin');
    Route::get('/delete/{id}', [OrdersController::class, 'Sellerdelete'])->name('seller.order.delete')->middleware('admin');
});

//----------Shipping Charges--------------- 
Route::prefix('shipping-charges')->group(function () {

    Route::get('/', [ShippingChargesController::class, 'Index'])->name('shipping.charges.index')->middleware('admin');
    Route::post('/store', [ShippingChargesController::class, 'Store'])->name('shipping.charges.store')->middleware('admin');
    Route::get('/delete/{id}', [ShippingChargesController::class, 'Destroy'])->name('shipping.charges.delete')->middleware('admin');
    Route::get('/edit/{id}', [ShippingChargesController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [ShippingChargesController::class, 'Update'])->name('shipping.charges.update')->middleware('admin');


});
//----------End Shipping Charges--------------- 
//----------SEO--------------- 
Route::prefix('seo')->group(function () {

    Route::get('/', [SeoController::class, 'SeoService'])->name('seo.service')->middleware('admin');
    Route::post('/seo/service/update/{id}', [SeoController::class, 'SeoServiceUpdate'])->name('seo.service.update')->middleware('admin');

});
//----------End SEO--------------- 
//----------Web Setting--------------- 
Route::prefix('websetting')->group(function () {

    Route::get('/', [SettingController::class, 'WebSetting'])->name('websetting.index')->middleware('admin');
    Route::post('/update/{id}', [SettingController::class, 'WebSettingUpdate'])->name('websetting.update')->middleware('admin');

});
//----------End Web Setting--------------- 


//----------Left Right Hero Ads--------------- 
Route::prefix('left-right-hero-ads')->group(function () {

    Route::get('/', [LeftRightHeroAdsController::class, 'LeftRightHeroAds'])->name('left_right_hero_ads.index')->middleware('admin');
    Route::post('/update/{id}', [LeftRightHeroAdsController::class, 'LeftRightHeroAdsUpdate'])->name('left_right_hero_ads.update')->middleware('admin');

});
//----------End Left Right Hero Ads--------------- 


//----------Left_Hero_Slider--------------- 
Route::prefix('left-hero-slider')->group(function () {

    Route::get('/', [LeftHeroSliderController::class, 'Index'])->name('left_hero_slider.index')->middleware('admin');
    Route::post('/store', [LeftHeroSliderController::class, 'Store'])->name('left_hero_slider.store')->middleware('admin');
    Route::get('/delete/{id}', [LeftHeroSliderController::class, 'Destroy'])->name('left_hero_slider.delete')->middleware('admin');
    Route::get('/edit/{id}', [LeftHeroSliderController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [LeftHeroSliderController::class, 'Update'])->name('left_hero_slider.update')->middleware('admin');

});
//----------End Left_Hero_Slider--------------- 

//----------Main_Hero--------------- 
Route::prefix('main-hero')->group(function () {

    Route::get('/', [MainHeroController::class, 'Index'])->name('main_hero.index')->middleware('admin');
    Route::post('/store', [MainHeroController::class, 'Store'])->name('main_hero.store')->middleware('admin');
    Route::get('/delete/{id}', [MainHeroController::class, 'Destroy'])->name('main_hero.delete')->middleware('admin');
    Route::get('/edit/{id}', [MainHeroController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [MainHeroController::class, 'Update'])->name('main_hero.update')->middleware('admin');

});
//----------End Main_Hero--------------- 

//----------Right Hero Slider--------------- 
Route::prefix('right-hero-slider')->group(function () {

    Route::get('/', [RightHeroSliderController::class, 'Index'])->name('right_hero_slider.index')->middleware('admin');
    Route::post('/store', [RightHeroSliderController::class, 'Store'])->name('right_hero_slider.store')->middleware('admin');
    Route::get('/delete/{id}', [RightHeroSliderController::class, 'Destroy'])->name('right_hero_slider.delete')->middleware('admin');
    Route::get('/edit/{id}', [RightHeroSliderController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [RightHeroSliderController::class, 'Update'])->name('right_hero_slider.update')->middleware('admin');

});
//----------End Right Hero Slider--------------- 








//----------Payment Gateway--------------- 
Route::prefix('payment-gateway')->group(function () {

    Route::get('/', [PaymentsGatewayController::class, 'PaymentGateway'])->name('payment.gateway')->middleware('admin');
    Route::post('/update', [PaymentsGatewayController::class, 'PaymentGateUpdate'])->name('payment.gate.update')->middleware('admin');

});
//----------End Payment Gateway--------------- 

//----------Pages --------------- 
Route::prefix('page')->group(function () {

    Route::get('/', [PageController::class, 'PageIndex'])->name('page.index')->middleware('admin');
    Route::get('/create', [PageController::class, 'PageCreate'])->name('page.create')->middleware('admin');
    Route::post('/store', [PageController::class, 'PageStore'])->name('page.store')->middleware('admin');
    Route::get('/delete/{id}', [PageController::class, 'PageDelete'])->name('page.delete')->middleware('admin');
    Route::get('/edit/{id}', [PageController::class, 'PageEdit'])->name('page.edit')->middleware('admin');
    Route::post('/update/{id}', [PageController::class, 'PageUpdate'])->name('page.update')->middleware('admin');
});
//----------End Pages--------------- 


//----------Pages --------------- 
Route::prefix('blogs')->group(function () {

    Route::get('/', [PageController::class, 'BlogIndex'])->name('blogs.index')->middleware('admin');
    Route::get('/create', [PageController::class, 'BlogCreate'])->name('blogs.create')->middleware('admin');
    Route::post('/store', [PageController::class, 'BlogStore'])->name('blogs.store')->middleware('admin');
    Route::get('/delete/{id}', [PageController::class, 'BlogDelete'])->name('blogs.delete')->middleware('admin');
    Route::get('/edit/{id}', [PageController::class, 'BlogEdit'])->name('blogs.edit')->middleware('admin');
    Route::post('/update/{id}', [PageController::class, 'BlogUpdate'])->name('blogs.update')->middleware('admin');
});
//----------End Pages--------------- 












//----------Policy --------------- 
Route::prefix('policy')->group(function () {

    Route::get('/', [PageController::class, 'PolicyIndex'])->name('policy.index')->middleware('admin');
    Route::get('/create', [PageController::class, 'PolicyCreate'])->name('policy.create')->middleware('admin');
    Route::post('/store', [PageController::class, 'PolicyStore'])->name('policy.store')->middleware('admin');
    Route::get('/delete/{id}', [PageController::class, 'PolicyDelete'])->name('policy.delete')->middleware('admin');
    Route::get('/edit/{id}', [PageController::class, 'PolicyEdit'])->name('policy.edit')->middleware('admin');
    Route::post('/update/{id}', [PageController::class, 'PolicyUpdate'])->name('policy.update')->middleware('admin');
});
//----------End Policy--------------- 
//----------Product --------------- 
Route::prefix('product')->group(function () {

    Route::get('/', [ProductController::class, 'Index'])->name('product.index')->middleware('admin');
    Route::get('/create', [ProductController::class, 'Create'])->name('product.create')->middleware('admin');
    Route::post('/store', [ProductController::class, 'Store'])->name('product.store')->middleware('admin');
    Route::get('/delete/{id}', [ProductController::class, 'Destroy'])->name('product.delete')->middleware('admin');
    Route::get('/edit/{id}', [ProductController::class, 'Edit'])->name('product.edit')->middleware('admin');
    Route::post('/update', [ProductController::class, 'Update'])->name('product.update')->middleware('admin');
    Route::get('/active-featured/{id}', [ProductController::class, 'activefeatured'])->middleware('admin');
    Route::get('/not-featured/{id}', [ProductController::class, 'notfeatured'])->middleware('admin');
    Route::get('/active-flash/{id}', [ProductController::class, 'activeflash'])->middleware('admin');
    Route::get('/not-flash/{id}', [ProductController::class, 'notflash'])->middleware('admin');
    Route::get('/active-shop/{id}', [ProductController::class, 'activeshop'])->middleware('admin');
    Route::get('/not-shop/{id}', [ProductController::class, 'notshop'])->middleware('admin');
    Route::get('/active-deal/{id}', [ProductController::class, 'activedeal'])->middleware('admin');
    Route::get('/not-deal/{id}', [ProductController::class, 'notdeal'])->middleware('admin');
    Route::get('/active-trendy/{id}', [ProductController::class, 'activetrendy'])->middleware('admin');
    Route::get('/not-trendy/{id}', [ProductController::class, 'nottrendy'])->middleware('admin');
    Route::get('/active-slider/{id}', [ProductController::class, 'activeslider'])->middleware('admin');
    Route::get('/not-slider/{id}', [ProductController::class, 'notslider'])->middleware('admin');
    Route::get('/active-campaign-one/{id}', [ProductController::class, 'activecampaignone'])->middleware('admin');
    Route::get('/not-campaign-one/{id}', [ProductController::class, 'notcampaignone'])->middleware('admin');
    Route::get('/active-campaign-two/{id}', [ProductController::class, 'activecampaigntwo'])->middleware('admin');
    Route::get('/not-campaign-two/{id}', [ProductController::class, 'notcampaigntwo'])->middleware('admin');
    Route::get('/active-campaign-three/{id}', [ProductController::class, 'activecampaignthree'])->middleware('admin');
    Route::get('/not-campaign-three/{id}', [ProductController::class, 'notcampaignthree'])->middleware('admin');
    Route::get('/active-campaign-four/{id}', [ProductController::class, 'activecampaignfour'])->middleware('admin');
    Route::get('/not-campaign-four/{id}', [ProductController::class, 'notcampaignfour'])->middleware('admin');
    Route::get('/active-status/{id}', [ProductController::class, 'activestatus'])->middleware('admin');
    Route::get('/not-status/{id}', [ProductController::class, 'notstatus'])->middleware('admin');


    //  Upload bulk product
    Route::get('/bulk-product', [ProductController::class, 'BulkProduct'])->name('bulk.product')->middleware('admin');
    Route::post('/bulk-product-import', [ProductController::class, 'BulkProductImport'])->name('bulk.product.import')->middleware('admin');
    Route::get('/bulk-product-export', [ProductController::class, 'BulkProductExport'])->name('bulk.product.export')->middleware('admin');


});
//----------End Product--------------- 

//----------Coupon--------------- 
Route::prefix('coupon')->group(function () {

    Route::get('/', [CouponController::class, 'Index'])->name('coupon.index')->middleware('admin');
    Route::post('/store', [CouponController::class, 'Store'])->name('coupon.store')->middleware('admin');
    Route::delete('/delete/{id}', [CouponController::class, 'Destroy'])->name('coupon.delete')->middleware('admin');
    Route::get('/edit/{id}', [CouponController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [CouponController::class, 'Update'])->name('coupon.update')->middleware('admin');
});
//----------End Coupon--------------- 

//----------Campaign One--------------- 
Route::prefix('campaign-one')->group(function () {

    Route::get('/', [CampaignOneController::class, 'Index'])->name('campaign_one.index')->middleware('admin');
    Route::post('/store', [CampaignOneController::class, 'Store'])->name('campaign_one.store')->middleware('admin');
    Route::get('/delete/{id}', [CampaignOneController::class, 'Destroy'])->name('campaign_one.delete')->middleware('admin');
    Route::get('/edit/{id}', [CampaignOneController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [CampaignOneController::class, 'Update'])->name('campaign_one.update')->middleware('admin');
});
//----------End Campaign One---------------


//----------Campaign One Product--------------- 
Route::prefix('campaign-one-product')->group(function () {

    Route::get('/{campaign_id}', [CampaignOneController::class, 'CampaignOneProduct'])->name('campaign_one.product')->middleware('admin');
    Route::get('/add/{id}/{campaign_id}', [CampaignOneController::class, 'ProductAddToCampaignOne'])->name('add.product.to.campaign_one')->middleware('admin');
    Route::get('/list/{campaign_id}', [CampaignOneController::class, 'ProductListCampaignOne'])->name('campaign_one.product.list')->middleware('admin');
    Route::get('/remove/{id}', [CampaignOneController::class, 'CampaignOneRemoveProduct'])->name('campaign_one.product.remove')->middleware('admin');

});
//----------End Campaign One Product---------------


//----------Campaign Two--------------- 
Route::prefix('campaign-two')->group(function () {

    Route::get('/', [CampaignTwoController::class, 'Index'])->name('campaign_two.index')->middleware('admin');
    Route::post('/store', [CampaignTwoController::class, 'Store'])->name('campaign_two.store')->middleware('admin');
    Route::get('/delete/{id}', [CampaignTwoController::class, 'Destroy'])->name('campaign_two.delete')->middleware('admin');
    Route::get('/edit/{id}', [CampaignTwoController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [CampaignTwoController::class, 'Update'])->name('campaign_two.update')->middleware('admin');
});
//----------End Campaign Two---------------


//----------Campaign Two Product--------------- 
Route::prefix('campaign-two-product')->group(function () {

    Route::get('/{campaign_id}', [CampaignTwoController::class, 'CampaignTwoProduct'])->name('campaign_two.product')->middleware('admin');
    Route::get('/add/{id}/{campaign_id}', [CampaignTwoController::class, 'ProductAddToCampaignTwo'])->name('add.product.to.campaign_two')->middleware('admin');
    Route::get('/list/{campaign_id}', [CampaignTwoController::class, 'ProductListCampaignTwo'])->name('campaign_two.product.list')->middleware('admin');
    Route::get('/remove/{id}', [CampaignTwoController::class, 'CampaignTwoRemoveProduct'])->name('campaign_two.product.remove')->middleware('admin');

});
//----------End Campaign Two Product---------------


//----------Campaign Three--------------- 
Route::prefix('campaign-three')->group(function () {

    Route::get('/', [CampaignThreeController::class, 'Index'])->name('campaign_three.index')->middleware('admin');
    Route::post('/store', [CampaignThreeController::class, 'Store'])->name('campaign_three.store')->middleware('admin');
    Route::get('/delete/{id}', [CampaignThreeController::class, 'Destroy'])->name('campaign_three.delete')->middleware('admin');
    Route::get('/edit/{id}', [CampaignThreeController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [CampaignThreeController::class, 'Update'])->name('campaign_three.update')->middleware('admin');
});
//----------End Campaign Two---------------


//----------Campaign Three Product--------------- 
Route::prefix('campaign-three-product')->group(function () {

    Route::get('/{campaign_id}', [CampaignThreeController::class, 'CampaignThreeProduct'])->name('campaign_three.product')->middleware('admin');
    Route::get('/add/{id}/{campaign_id}', [CampaignThreeController::class, 'ProductAddToCampaignThree'])->name('add.product.to.campaign_three')->middleware('admin');
    Route::get('/list/{campaign_id}', [CampaignThreeController::class, 'ProductListCampaignThree'])->name('campaign_three.product.list')->middleware('admin');
    Route::get('/remove/{id}', [CampaignThreeController::class, 'CampaignThreeRemoveProduct'])->name('campaign_three.product.remove')->middleware('admin');

});
//----------End Campaign Three Product---------------


//----------Campaign Four--------------- 
Route::prefix('campaign-four')->group(function () {

    Route::get('/', [CampaignFourController::class, 'Index'])->name('campaign_four.index')->middleware('admin');
    Route::post('/store', [CampaignFourController::class, 'Store'])->name('campaign_four.store')->middleware('admin');
    Route::get('/delete/{id}', [CampaignFourController::class, 'Destroy'])->name('campaign_four.delete')->middleware('admin');
    Route::get('/edit/{id}', [CampaignFourController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [CampaignFourController::class, 'Update'])->name('campaign_four.update')->middleware('admin');
});
//----------End Campaign Four---------------


//----------Campaign Four Product--------------- 
Route::prefix('campaign-four-product')->group(function () {

    Route::get('/{campaign_id}', [CampaignFourController::class, 'CampaignFourProduct'])->name('campaign_four.product')->middleware('admin');
    Route::get('/add/{id}/{campaign_id}', [CampaignFourController::class, 'ProductAddToCampaignFour'])->name('add.product.to.campaign_four')->middleware('admin');
    Route::get('/list/{campaign_id}', [CampaignFourController::class, 'ProductListCampaignFour'])->name('campaign_four.product.list')->middleware('admin');
    Route::get('/remove/{id}', [CampaignFourController::class, 'CampaignFourRemoveProduct'])->name('campaign_four.product.remove')->middleware('admin');

});
//----------End Campaign Four Product---------------


//----------Flash Sale--------------- 
Route::prefix('flash-sale')->group(function () {

    Route::get('/', [FlashSaleController::class, 'Index'])->name('flash_sale.index')->middleware('admin');
    Route::post('/store', [FlashSaleController::class, 'Store'])->name('flash_sale.store')->middleware('admin');
    Route::get('/delete/{id}', [FlashSaleController::class, 'Destroy'])->name('flash_sale.delete')->middleware('admin');
    Route::get('/edit/{id}', [FlashSaleController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [FlashSaleController::class, 'Update'])->name('flash_sale.update')->middleware('admin');
});
//----------End Flash Sale---------------


//----------Flash Sale Product--------------- 
Route::prefix('flash-sale-product')->group(function () {

    Route::get('/{flash_id}', [FlashSaleController::class, 'FlashSaleProduct'])->name('flash_sale.product')->middleware('admin');
    Route::get('/add/{id}/{flash_id}', [FlashSaleController::class, 'ProductAddToFlashSale'])->name('add.product.to.flash_sale')->middleware('admin');
    Route::get('/list/{flash_id}', [FlashSaleController::class, 'ProductListFlashSale'])->name('flash_sale.product.list')->middleware('admin');
    Route::get('/remove/{id}', [FlashSaleController::class, 'FlashSaleRemoveProduct'])->name('flash_sale.product.remove')->middleware('admin');

});
//----------End Flash Sale Product---------------


//----------Shop Sale--------------- 
Route::prefix('shop-sale')->group(function () {

    Route::get('/', [ShopSaleController::class, 'Index'])->name('shop_sale.index')->middleware('admin');
    Route::post('/store', [ShopSaleController::class, 'Store'])->name('shop_sale.store')->middleware('admin');
    Route::get('/delete/{id}', [ShopSaleController::class, 'Destroy'])->name('shop_sale.delete')->middleware('admin');
    Route::get('/edit/{id}', [ShopSaleController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [ShopSaleController::class, 'Update'])->name('shop_sale.update')->middleware('admin');
});
//----------End Shop Sale---------------


//----------Shop Sale Product--------------- 
Route::prefix('shop-sale-product')->group(function () {

    Route::get('/{shop_id}', [ShopSaleController::class, 'ShopSaleProduct'])->name('shop_sale.product')->middleware('admin');
    Route::get('/add/{id}/{shop_id}', [ShopSaleController::class, 'ProductAddToShopSale'])->name('add.product.to.shop_sale')->middleware('admin');
    Route::get('/list/{shop_id}', [ShopSaleController::class, 'ProductListShopSale'])->name('shop_sale.product.list')->middleware('admin');
    Route::get('/remove/{id}', [ShopSaleController::class, 'ShopSaleRemoveProduct'])->name('shop_sale.product.remove')->middleware('admin');

});
//----------End Shop Sale Product---------------


//----------Pickup-Point--------------- 
Route::prefix('pickup-point')->group(function () {

    Route::get('/', [PickupPointController::class, 'Index'])->name('pickup.point.index')->middleware('admin');
    Route::post('/store', [PickupPointController::class, 'Store'])->name('pickup.point.store')->middleware('admin');
    Route::delete('/delete/{id}', [PickupPointController::class, 'Destroy'])->name('pickup.point.delete')->middleware('admin');
    Route::get('/edit/{id}', [PickupPointController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [PickupPointController::class, 'Update'])->name('pickup.point.update')->middleware('admin');
});
//----------End Pickup Point--------------- 

//----------Ticket--------------- 
Route::prefix('ticket')->group(function () {

    Route::get('/', [TicketController::class, 'Index'])->name('admin.ticket.index')->middleware('admin');
    Route::get('/show/{id}', [TicketController::class, 'ShowTicket'])->name('admin.ticket.show')->middleware('admin');
    Route::post('/reply', [TicketController::class, 'ReplyTicket'])->name('admin.store.reply')->middleware('admin');
    Route::get('/close/{id}', [TicketController::class, 'CloseTicket'])->name('admin.close.ticket')->middleware('admin');
    Route::delete('/delete/{id}', [TicketController::class, 'Destroy'])->name('admin.ticket.delete')->middleware('admin');
});
//----------End Ticket--------------- 


//----------Portraits--------------- 
Route::prefix('portrait')->group(function () {

    Route::get('/', [PortraitController::class, 'Index'])->name('portrait.index')->middleware('admin');
    Route::post('/store', [PortraitController::class, 'Store'])->name('portrait.store')->middleware('admin');
    Route::get('/delete/{id}', [PortraitController::class, 'Destroy'])->name('portrait.delete')->middleware('admin');
    Route::get('/edit/{id}', [PortraitController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [PortraitController::class, 'Update'])->name('portrait.update')->middleware('admin');


});
//----------End Portraits--------------- 

//----------Banner Ads--------------- 
Route::prefix('banner-ads')->group(function () {

    Route::get('/', [BannerAdsController::class, 'Index'])->name('banner_ads.index')->middleware('admin');
    Route::post('/store', [BannerAdsController::class, 'Store'])->name('banner_ads.store')->middleware('admin');
    Route::get('/delete/{id}', [BannerAdsController::class, 'Destroy'])->name('banner_ads.delete')->middleware('admin');
    Route::get('/edit/{id}', [BannerAdsController::class, 'Edit'])->middleware('admin');
    Route::post('/update', [BannerAdsController::class, 'Update'])->name('banner_ads.update')->middleware('admin');


});
//----------End Banner Ads--------------- 
//----------All Customer--------------- 
Route::prefix('all-customer')->group(function () {

    Route::get('/', [AdminController::class, 'AllCustomerIndex'])->name('all.customer.index')->middleware('admin');

});
//----------End Customer--------------- 
Route::prefix('admin-review')->group(function () {

    Route::get('/list', [OrdersController::class, 'AdminReview'])->name('admin.review')->middleware('admin');

});
//----------All Customer--------------- 
Route::prefix('all-newsletter')->group(function () {

    Route::get('/', [AdminController::class, 'AllNewsLetter'])->name('all.newsletter.index')->middleware('admin');

});
//----------End Customer--------------- 
//---------- Admin Access--------------- 
Route::prefix('admin-access-role')->group(function () {

    Route::get('/', [AdminController::class, 'AdminAccessIndex'])->name('admin.access.index')->middleware('admin');
    // for Role
    Route::get('/manage', [AdminController::class, 'AdminRoleIndex'])->name('admin.role.index')->middleware('admin');
    Route::get('/create', [AdminController::class, 'AdminRoleCreate'])->name('admin.role.create')->middleware('admin');
    Route::post('/store', [AdminController::class, 'AdminRoleStore'])->name('admin.role.store')->middleware('admin');
    Route::get('/delete/{id}', [AdminController::class, 'AdminRoleDestroy'])->name('admin.role.delete')->middleware('admin');

    Route::get('/edit/{id}', [AdminController::class, 'AdminRoleEdit'])->name('admin.role.edit')->middleware('admin');

    Route::post('/update/{id}', [AdminController::class, 'AdminRoleUpdate'])->name('admin.role.update')->middleware('admin');

});
//----------End Admin Access--------------- 

//----------Active/Inactive Seller--------------- 
Route::prefix('seller')->group(function () {

    Route::get('/inactive', [AdminController::class, 'InactiveSeller'])->name('inactive.seller')->middleware('admin');
    Route::get('/active', [AdminController::class, 'ActiveSeller'])->name('active.seller')->middleware('admin');

    Route::get('/inactive/seller/details/{id}', [AdminController::class, 'InactiveSellerDetails'])->name('inactive.seller.details')->middleware('admin');
    Route::post('/active/seller/approve', [AdminController::class, 'ActiveSellerApprove'])->name('active.seller.approve')->middleware('admin');
    Route::get('/active/seller/details/{id}', [AdminController::class, 'ActiveSellerDetails'])->name('active.seller.details')->middleware('admin');
    Route::post('/inactive/seller/approve', [AdminController::class, 'InactiveSellerApprove'])->name('inactive.seller.approve')->middleware('admin');

    Route::get('/all-seller', [AdminController::class, 'AllSeller'])->name('all.seller')->middleware('admin');
    Route::get('/seller-details/{id}', [AdminController::class, 'SellerDetails'])->name('seller.details')->middleware('admin');

    Route::post('/update/order/status', [AdminController::class, 'UpdateStatus'])->name('seller.updates.order.status')->middleware('admin');
    Route::get('/view/order/{id}', [AdminController::class, 'ViewOrder'])->middleware('admin');
    Route::get('/delete/{id}', [AdminController::class, 'delete'])->name('seller.order.delete')->middleware('admin');
    //product
    Route::get('product/edit/{id}', [AdminController::class, 'SellerProductEdit'])->middleware('admin');
    Route::post('product/update', [AdminController::class, 'SellerProductUpdate'])->name('seller.id.product.update')->middleware('admin');
    Route::get('seller/product/delete/{id}', [AdminController::class, 'SellerProductDelete'])->name('seller.products.delete')->middleware('admin');

    Route::get('view/payout/{id}', [AdminController::class, 'SellerViewPayout'])->middleware('admin');
    Route::post('view/payout/update', [AdminController::class, 'SellerPayoutUpdate'])->name('seller.payout.update')->middleware('admin');



});
//----------End Active/Inactive Seller--------------- 


// Forget password

Route::get('/admin/forget-password', [ForgetPasswordController::class, 'AdminForgetPassword'])->name('admin.forget.password');
Route::post('/admin/forget-password', [ForgetPasswordController::class, 'AdminForgetPasswordPost'])->name('admin.forget.password.post');
Route::get('/admin/resets-password/{token}', [ForgetPasswordController::class, 'AdminResetPassword'])->name('admin.resets.password');
Route::post('/admin/resets-password', [ForgetPasswordController::class, 'AdminResetPasswordPost'])->name('admin.resets.password.post');






Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__ . '/auth.php';
