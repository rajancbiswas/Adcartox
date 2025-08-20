<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Seller;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;
use File;
use App\Models\Admin;
use App\Models\Product;
use App\Notifications\SellerRegistration;
use Illuminate\Support\Facades\Notification;

class SellerController extends Controller
{
    //seller login page
    public function SellerIndex()
    {
        return view('seller.login');
    }

    //seller dashboard 
    public function SellerDashboard()
    {

        $id = Auth::guard('seller')->user()->id;

        $product = DB::table('products')->where('seller_id', $id)->count();

        $pending_sell = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')->where('status', 0)->sum('total');
        $total_sell = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')->where('status', 3)->sum('total');


        $current_balance = $total_sell - 100;


        $orders = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->count();



        $order_pending = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 0)->count();

        $order_recieved = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 1)->count();

        $order_delivery = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 3)->count();

        $order_cancel = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 5)->count();



        $review = DB::table('reviews')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->where('products.seller_id', $id)
            ->count();

        $latest_orders = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')->limit(8)->get();





        $most_view_product = DB::table('products')->orderBy('product_views', 'DESC')->where('seller_id', $id)->limit(8)->get();


        $newest_seller = DB::table('sellers')->orderBy('id', 'DESC')->limit(5)->get();
        $salesData = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->select(DB::raw('orders.date as date'), DB::raw('sum(orders.total) as total_sales'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $monthly_salesData = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->select(DB::raw('orders.month as month'), DB::raw('sum(orders.total) as total_sales'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('seller.seller_master', compact('product', 'pending_sell', 'orders', 'total_sell', 'order_pending', 'order_recieved', 'order_delivery', 'order_cancel', 'review', 'latest_orders', 'most_view_product', 'newest_seller', 'salesData', 'monthly_salesData', 'current_balance'));

    }
    //seller register page
    public function SellerRegister()
    {
        return view('seller.register');
    }

    //seller register create
    public function SellerRegisterCreate(Request $request)
    {

        $validated = $request->validate(
            [

                'owner_name' => 'required',
                'email' => 'required|unique:sellers|max:155',
                'phone' => 'required',
                'password' => 'required|min:6|confirmed',
                'shop_name' => 'required|unique:sellers|max:160',
                'checkbox' => 'required|accepted',
                //'g-recaptcha-response' => 'required|captcha',
            ],
            [
                'g-recaptcha-response' => 'Please verify that you are not a robot.',
                'captcha' => 'Captcha error! try again later.',
                'checkbox' => 'You must agree to the terms and conditions',

            ]
        );

        $selleradmin = Admin::where('status', 0)->get();

        Seller::insert([
            'owner_name' => $request->owner_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'shop_name' => $request->shop_name,
            'created_at' => Carbon::now(),
        ]);


        Notification::send($selleradmin, new SellerRegistration($request));
        return redirect()->route('seller_login_form')->with('error', 'Seller Create Succesfully');

    }

    //seller login
    public function SellerLogin(Request $request)
    {
        $check = $request->all();

        if (Auth::guard('seller')->attempt(['email' => $check['email'], 'password' => $check['password']])) {
            return redirect()->route('seller.dashboard')->with('error', 'Seller Login Succesfully');
        } else {
            return back()->with('error', 'Invalid Email or Password');
        }
    }

    //seller logout 
    public function SellerLogout()
    {
        Auth::guard('seller')->logout();
        return redirect()->route('seller_login_form')->with('error', 'Logout Succesfully');
    }

    //seller profile view
    public function ProfileView()
    {
        $data = Auth::guard('seller')->user();
        return view('seller.setting.profile_view', compact('data'));
    }

    public function ProfileSetting()
    {
        $data = Auth::guard('seller')->user();
        return view('seller.setting.profile_info', compact('data'));
    }

    //seller profile setting update
    public function ProfileSettingUpdate(Request $request)
    {

        $id = Auth::guard('seller')->id();
        $data = array();
        $data['owner_name'] = $request->owner_name;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;
        $data['address'] = $request->address;
        $data['city'] = $request->city;
        $data['state'] = $request->state;
        $data['country'] = $request->country;
        $data['shop_name'] = $request->shop_name;
        $data['shop_address'] = $request->shop_address;
        $data['meta_title'] = $request->meta_title;
        $data['meta_description'] = $request->meta_description;

        // shop_logo
        if ($request->shop_logo) {
            if (File::exists($request->old_shop_logo)) {
                unlink($request->old_shop_logo);
            }
            $logo = $request->shop_logo;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/seller/image/shop_logo/', $logo_name);
            $data['shop_logo'] = 'public/seller/image/shop_logo/' . $logo_name;
            DB::table('sellers')->where('id', $id)->update($data);
            return redirect()->back()->with('success', 'Profile Update Succesfully');

        } else {
            $data['shop_logo'] = $request->old_shop_logo;
            DB::table('sellers')->where('id', $id)->update($data);
            return redirect()->back()->with('success', 'Profile Update Succesfully');
        }

    }
    public function ProfilePasswordChange()
    {
        $data = Auth::guard('seller')->user();
        return view('seller.setting.password_change', compact('data'));
    }

    //password Update
    public function ProfilePasswordUpdate(Request $request)
    {
        $validated = $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);


        $current_password = Auth::guard('seller')->user()->password;
        $oldpass = $request->old_password;
        $new_password = $request->password;
        if (Hash::check($oldpass, $current_password)) {
            $user = Seller::findorfail(Auth::guard('seller')->id());
            $user->password = Hash::make($request->password);
            $user->save();
            Auth::guard('seller')->logout();
            return redirect()->route('seller_login_form')->with('success', 'Password Change Succesfully!');

        } else {
            return redirect()->route('seller_login_form')->with('error', 'Something went wrong!');

        }
    }



}


