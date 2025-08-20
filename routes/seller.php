<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Seller\SellerController;
use App\Http\Controllers\Seller\SellerProductController;
use App\Http\Controllers\Seller\OrderController;
use App\Http\Controllers\ForgetPasswordController;



// -------------Seller Route---------------

Route::prefix('seller')->group(function () {

    Route::get('/login', [SellerController::class, 'SellerIndex'])->name('seller_login_form');
    Route::post('/login/owner', [SellerController::class, 'SellerLogin'])->name('seller.login');
    Route::get('/register', [SellerController::class, 'SellerRegister'])->name('seller.register');
    Route::post('/register/create', [SellerController::class, 'SellerRegisterCreate'])->name('seller.register.create');
    Route::get('/logout', [SellerController::class, 'SellerLogout'])->name('seller.logout')->middleware('seller');
    Route::get('/dashboard', [SellerController::class, 'SellerDashboard'])->name('seller.dashboard')->middleware('seller');
    Route::get('/profile/view/', [SellerController::class, 'ProfileView'])->name('seller.profile.view')->middleware('seller');
    Route::get('/profile/setting/', [SellerController::class, 'ProfileSetting'])->name('seller.profile.setting')->middleware('seller');
    Route::post('/profile/setting/update', [SellerController::class, 'ProfileSettingUpdate'])->name('seller.profile.setting.update')->middleware('seller');
    Route::get('/profile/password/change', [SellerController::class, 'ProfilePasswordChange'])->name('seller.profile.password.change')->middleware('seller');
    Route::post('/profile/password/update', [SellerController::class, 'ProfilePasswordUpdate'])->name('seller.profile.password.update')->middleware('seller');

});
// -------------End Seller Route---------------


//----------Product --------------- 
Route::prefix('seller')->group(function () {

    Route::get('/', [SellerProductController::class, 'Index'])->name('seller.product.index')->middleware('seller');
    Route::get('/create', [SellerProductController::class, 'Create'])->name('seller.product.create')->middleware('seller');
    Route::post('/store', [SellerProductController::class, 'Store'])->name('seller.product.store')->middleware('seller');
    Route::get('/delete/{id}', [SellerProductController::class, 'Destroy'])->name('seller.product.delete')->middleware('seller');
    Route::get('/edit/{id}', [SellerProductController::class, 'Edit'])->name('seller.product.edit')->middleware('seller');
    Route::post('/update', [SellerProductController::class, 'Update'])->name('seller.product.update')->middleware('seller');
    Route::get('/active-featured/{id}', [SellerProductController::class, 'activefeatured'])->middleware('seller');
    Route::get('/not-featured/{id}', [SellerProductController::class, 'notfeatured'])->middleware('seller');
    Route::get('/active-flash/{id}', [SellerProductController::class, 'activeflash'])->middleware('seller');
    Route::get('/not-flash/{id}', [SellerProductController::class, 'notflash'])->middleware('seller');
    Route::get('/active-shop/{id}', [SellerProductController::class, 'activeshop'])->middleware('seller');
    Route::get('/not-shop/{id}', [SellerProductController::class, 'notshop'])->middleware('seller');
    Route::get('/active-deal/{id}', [SellerProductController::class, 'activedeal'])->middleware('seller');
    Route::get('/not-deal/{id}', [SellerProductController::class, 'notdeal'])->middleware('seller');
    Route::get('/active-trendy/{id}', [SellerProductController::class, 'activetrendy'])->middleware('seller');
    Route::get('/not-trendy/{id}', [SellerProductController::class, 'nottrendy'])->middleware('seller');
    Route::get('/active-slider/{id}', [SellerProductController::class, 'activeslider'])->middleware('seller');
    Route::get('/not-slider/{id}', [SellerProductController::class, 'notslider'])->middleware('seller');
    Route::get('/active-campaign-one/{id}', [SellerProductController::class, 'activecampaignone'])->middleware('seller');
    Route::get('/not-campaign-one/{id}', [SellerProductController::class, 'notcampaignone'])->middleware('seller');
    Route::get('/active-campaign-two/{id}', [SellerProductController::class, 'activecampaigntwo'])->middleware('seller');
    Route::get('/not-campaign-two/{id}', [SellerProductController::class, 'notcampaigntwo'])->middleware('seller');
    Route::get('/active-campaign-three/{id}', [SellerProductController::class, 'activecampaignthree'])->middleware('seller');
    Route::get('/not-campaign-three/{id}', [SellerProductController::class, 'notcampaignthree'])->middleware('seller');
    Route::get('/active-campaign-four/{id}', [SellerProductController::class, 'activecampaignfour'])->middleware('seller');
    Route::get('/not-campaign-four/{id}', [SellerProductController::class, 'notcampaignfour'])->middleware('seller');
    Route::get('/active-status/{id}', [SellerProductController::class, 'activestatus'])->middleware('seller');
    Route::get('/not-status/{id}', [SellerProductController::class, 'notstatus'])->middleware('seller');


});
//----------End Product--------------- 

// ----------All Seller Order--------------
Route::prefix('sellers-all-orders')->group(function () {

    Route::get('/list', [OrderController::class, 'SellerIndex'])->name('sellers.orders.index')->middleware('seller');
    Route::get('/edit/{id}', [OrderController::class, 'SellerEditOrder'])->middleware('seller');
    Route::post('/update/order/status', [OrderController::class, 'SellerUpdateStatus'])->name('sellers.update.order.status')->middleware('seller');
    Route::get('/view/order/{id}', [OrderController::class, 'SellerViewOrder'])->middleware('seller');
    Route::get('/prints/{id}', [OrderController::class, 'OrderPrints'])->name('seller.order.prints')->middleware('seller');
    Route::get('/delete/{id}', [OrderController::class, 'Sellerdelete'])->name('sellers.order.delete')->middleware('seller');
});
// ----------All Seller Order--------------
Route::prefix('seller-review')->group(function () {

    Route::get('/list', [OrderController::class, 'SellerReview'])->name('sellers.review')->middleware('seller');

});
Route::prefix('seller-payout')->group(function () {

    Route::get('/setting/bank/info', [OrderController::class, 'SellerBankIndex'])->name('sellers.bank.index')->middleware('seller');

    Route::get('/setting/bank/create', [OrderController::class, 'SellerBankCreate'])->name('sellers.bank.create')->middleware('seller');

    Route::post('/setting/bank/store', [OrderController::class, 'SellerBankStore'])->name('sellers.bank.store')->middleware('seller');

    Route::get('/setting/bank/', [OrderController::class, 'SellerBankSetting'])->name('sellers.bank.setting')->middleware('seller');

    Route::post('/setting/bank/update', [OrderController::class, 'SellerUpdateBankSetting'])->name('sellers.update.bank.setting')->middleware('seller');


    Route::get('/list', [OrderController::class, 'SellerPayoutList'])->name('sellers.payout.list')->middleware('seller');
    Route::get('/request/payment', [OrderController::class, 'SellerPayoutRequest'])->name('seller.request.payment')->middleware('seller');
    Route::post('/withdraw/request', [OrderController::class, 'SellerPayoutWithdrawals'])->name('seller.withdraw.request')->middleware('seller');


    Route::get('/withdraw/complete', [OrderController::class, 'SellerPayoutComplete'])->name('sellers.payout.complete')->middleware('seller');



});


// Forget password

Route::get('/seller/forget-password', [ForgetPasswordController::class, 'SellerForgetPassword'])->name('seller.forget.password');
Route::post('/seller/forget-password', [ForgetPasswordController::class, 'SellerForgetPasswordPost'])->name('seller.forget.password.post');
Route::get('/seller/resets-password/{token}', [ForgetPasswordController::class, 'SellerResetPassword'])->name('seller.resets.password');
Route::post('/seller/resets-password', [ForgetPasswordController::class, 'SellerResetPasswordPost'])->name('seller.resets.password.post');




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
