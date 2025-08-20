<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Admin;
use App\Models\Seller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use File;
use DB;
use App\Notifications\SellerApproved;
use Illuminate\Support\Facades\Notification;
use DataTables;
use App\Mail\RecievedMail;
use Mail;
class AdminController extends Controller
{

    //admin login page
    public function Index()
    {
        return view('admin.login');
    }

    //admin dashboard view
    public function Dashboard()
    {
        $id = Auth::guard('admin')->user()->id;

        $product = DB::table('products')->where('seller_id', NULL)->count();

        $seller_product = DB::table('products')->whereNotNull('seller_id')->count();

        $customer = DB::table('customers')->count();

        $total_pending_sell = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 0)->sum('total');

        $total_sell = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 3)->sum('total');

        $order_pending = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 0)->count();

        $seller_order_pending = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 0)->count();
        $seller_order_delivery = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 3)->count();

        $order_delivery = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 3)->count();

        $order_cancel = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 5)->count();

        $review = DB::table('reviews')->count();
        $total_seller = DB::table('sellers')->count();

        $latest_orders = DB::table('orders')->orderBy('id', 'DESC')->limit(8)->get();
        $newest_customer = DB::table('customers')->orderBy('id', 'DESC')->limit(8)->get();
        $most_view_product = DB::table('products')->orderBy('product_views', 'DESC')->limit(8)->get();
        $newest_seller = DB::table('sellers')->orderBy('id', 'DESC')->limit(5)->get();

        $salesData = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->select(DB::raw('orders.date as date'), DB::raw('sum(orders.total) as total_sales'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $monthly_salesData = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->select(DB::raw('orders.month as month'), DB::raw('sum(orders.total) as total_sales'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topSaleCategories = DB::table('order_details')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.category_name', DB::raw('SUM(order_details.subtotal_price) as total_sales'))
            ->groupBy('categories.category_name')
            ->get();



        $pendingCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 0)->count();

        $receivedCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 1)->count();

        $shippedCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 2)->count();
        $completedCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 3)->count();
        $returnCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 4)->count();
        $cancelCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 5)->count();


        $seller_pendingCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 0)->count();

        $seller_receivedCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 1)->count();

        $seller_shippedCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 2)->count();
        $seller_completedCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 3)->count();
        $seller_returnCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 4)->count();

        $seller_cancelCount = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 5)->count();

        return view('admin.admin_master', compact('product', 'seller_product', 'customer', 'seller_order_pending', 'seller_order_delivery', 'total_pending_sell', 'total_sell', 'order_pending', 'order_delivery', 'order_cancel', 'review', 'total_seller', 'latest_orders', 'newest_customer', 'most_view_product', 'newest_seller', 'salesData', 'pendingCount', 'receivedCount', 'shippedCount', 'completedCount', 'returnCount', 'cancelCount', 'seller_pendingCount', 'seller_receivedCount', 'seller_shippedCount', 'seller_completedCount', 'seller_returnCount', 'seller_cancelCount', 'topSaleCategories', 'monthly_salesData'));
    }

    //admin register page
    public function AdminRegister()
    {
        return view('admin.register');
    }

    //data store
    public function AdminRegisterCreate(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required',
                'email' => 'required|unique:admins|max:155',
                'phone' => 'required',
                'password' => 'required|min:6|confirmed',
                'checkbox' => 'required|accepted',
            ],
            [
                'checkbox' => 'You must agree to the terms and conditions',

            ]
        );


        Admin::insert([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        return redirect()->route('login_form')->with('success', 'Admin Create Succesfully');

    }
    //admin login data request
    public function Login(Request $request)
    {
        $check = $request->all();
        if (Auth::guard('admin')->attempt(['email' => $check['email'], 'password' => $check['password']])) {
            if (isset($check['remember']) && !empty($check['remember'])) {
                setcookie("email", $check['email'], time() + 3600);
                setcookie("password", $check['password'], time() + 3600);
            } else {
                setcookie("email", "");
                setcookie("password", "");
            }

            return redirect()->route('admin.dashboard')->with('success', 'Admin Login Succesfully');
        } else {
            return back()->with('error', 'Invalid Email or Password');
        }
    }

    //admin logout
    public function AdminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('login_form')->with('error', 'Logout Succesfully');
    }

    //admin profile
    public function ProfileView()
    {
        $data = Auth::guard('admin')->user();
        return view('admin.setting.profile_view', compact('data'));
    }

    //admin profile setting
    public function ProfileSetting()
    {
        $data = Auth::guard('admin')->user();
        return view('admin.setting.profile_info', compact('data'));
    }
    public function ProfileSettingUpdate(Request $request)
    {

        $id = Auth::guard('admin')->id();
        $data = array();
        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;

        // Avatar
        if ($request->avatar) {
            if (File::exists($request->old_avatar)) {
                unlink($request->old_avatar);
            }
            $logo = $request->avatar;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/avatar/', $logo_name);
            $data['avatar'] = 'public/backend/image/avatar/' . $logo_name;
            DB::table('admins')->where('id', $id)->update($data);
            return redirect()->back()->with('success', 'Profile Update Succesfully');

        } else {
            $data['avatar'] = $request->old_avatar;
            DB::table('admins')->where('id', $id)->update($data);
            return redirect()->back()->with('success', 'Profile Update Succesfully');
        }

    }
    public function ProfilePasswordChange()
    {
        $data = Auth::guard('admin')->user();
        return view('admin.setting.password_change', compact('data'));
    }

    //password Update
    public function ProfilePasswordUpdate(Request $request)
    {
        $validated = $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);


        $current_password = Auth::guard('admin')->user()->password;  //login user password get
        $oldpass = $request->old_password;  //oldpassword get from input field
        $new_password = $request->password;  // newpassword get for new password
        if (Hash::check($oldpass, $current_password)) {  //checking oldpassword and currentuser password same or not
            $user = Admin::findorfail(Auth::guard('admin')->id());    //current user data get
            $user->password = Hash::make($request->password); //current user password hasing
            $user->save();  //finally save the password
            Auth::guard('admin')->logout();  //logout the admin user anmd redirect admin login panel not user login panel
            return redirect()->route('login_form')->with('success', 'Password Change Succesfully!');

        } else {
            return redirect()->route('login_form')->with('error', 'Something went wrong!');

        }
    }

    // all customer view
    public function AllCustomerIndex()
    {
        $all_customer = DB::table('customers')->get();
        return view('admin.all_customer.index', compact('all_customer'));

    }

    // all subscriber throw newsletter
    public function AllNewsLetter()
    {
        $subsciber = DB::table('newsletters')->get();
        return view('admin.all_newsletter.index', compact('subsciber'));

    }

    //admin access
    public function AdminAccessIndex()
    {
        $admin_access = DB::table('admins')->get();
        return view('admin.admin_access.index', compact('admin_access'));

    }
    //admin role
    public function AdminRoleIndex()
    {
        $role_access = DB::table('admins')->where('role_admin', 1)->get();
        return view('admin.admin_access.role_index', compact('role_access'));

    }
    //admin role create
    public function AdminRoleCreate()
    {
        return view('admin.admin_access.role_create');

    }

    //admin role store
    public function AdminRoleStore(Request $request)
    {


        $data = array();
        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['category'] = $request->category;
        $data['product'] = $request->product;
        $data['offer'] = $request->offer;
        $data['orders'] = $request->order;
        $data['customer'] = $request->customer;
        $data['ticket'] = $request->ticket;
        $data['report'] = $request->report;
        $data['setting'] = $request->setting;
        $data['userrole'] = $request->userrole;
        $data['seo'] = $request->seo;
        $data['role_admin'] = 1;
        DB::table('admins')->insert($data);
        return redirect()->back()->with('success', 'Role Create Succesfully!');

    }

    // Admin Role edit method
    public function AdminRoleEdit($id)
    {
        $data = DB::table('admins')->where('id', $id)->first();
        return view('admin.admin_access.role_edit', compact('data'));
    }

    //admin role update method
    public function AdminRoleUpdate(Request $request)
    {
        $id = $request->id;
        $data = array();
        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['category'] = $request->category;
        $data['product'] = $request->product;
        $data['offer'] = $request->offer;
        $data['orders'] = $request->order;
        $data['customer'] = $request->customer;
        $data['ticket'] = $request->ticket;
        $data['report'] = $request->report;
        $data['setting'] = $request->setting;
        $data['userrole'] = $request->userrole;
        $data['seo'] = $request->seo;

        DB::table('admins')->where('id', $id)->update($data);

        return redirect()->route('admin.role.index')->with('success', 'Role Update Succesfully!');


    }

    //admin role delete
    public function AdminRoleDestroy($id)
    {
        DB::table('admins')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Role Deleted Succesfully!');

    }



    //Seller Active and Inactive

    public function InactiveSeller()
    {
        $inActiveSeller = DB::table('sellers')->where('status', 0)->latest()->get();
        return view('admin.seller.inactive_seller', compact('inActiveSeller'));

    }


    public function ActiveSeller()
    {
        $ActiveSeller = DB::table('sellers')->where('status', 1)->latest()->get();
        return view('admin.seller.active_seller', compact('ActiveSeller'));

    }

    //admin permit seller inactive
    public function InactiveSellerDetails($id)
    {

        $inactiveSellerDetails = DB::table('sellers')->find($id);
        return view('admin.seller.inactive_seller_details', compact('inactiveSellerDetails'));

    }

    //admin seller approve
    public function ActiveSellerApprove(Request $request)
    {

        $seller_id = $request->id;

        DB::table('sellers')
            ->where('id', $seller_id)
            ->update(['status' => '1']);



        $adminseller = Seller::where('status', 1)->get();
        Notification::send($adminseller, new SellerApproved($request));
        return redirect()->route('active.seller')->with('success', 'Seller Active Successfully!');

    }

    //active seller details
    public function ActiveSellerDetails($id)
    {

        $activeSellerDetails = DB::table('sellers')->find($id);
        return view('admin.seller.active_seller_details', compact('activeSellerDetails'));

    }

    //inactive seller approve
    public function InactiveSellerApprove(Request $request)
    {

        $seller_id = $request->id;

        DB::table('sellers')
            ->where('id', $seller_id)
            ->update(['status' => '0']);

        return redirect()->route('inactive.seller')->with('success', 'Seller Inactive Successfully!');

    }

    //all seller list
    public function AllSeller()
    {
        $all_seller = DB::table('sellers')->latest()->get();

        return view('admin.seller.all_seller', compact('all_seller'));
    }

    //seller details
    public function SellerDetails($id)
    {
        $seller_details = DB::table('sellers')->find($id);
        $total_sell = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')->sum('total');

        $complete_sale = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')->where('status', 3)->sum('total');

        $product = DB::table('products')->where('seller_id', $id)->count();

        $order_pending = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 0)->count();

        $order_delivery = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')
            ->where('status', 3)->count();

        $all_order = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('order_details.seller_id', $id)
            ->whereNotNull('order_details.seller_id')
            ->orderByDesc('order_details.created_at')
            ->select('order_details.*', 'orders.*')->get();



        $all_product = Product::where('seller_id', $id)->get();

        $all_review = Review::join('products', 'reviews.product_id', '=', 'products.id')
            ->where('products.seller_id', $id)
            ->select('reviews.*')
            ->get();


        $data = DB::table('seller_bank_info')->where('seller_id', $id)->first();

        $withdraw_request = DB::table('withdrawals')->where('seller_id', $id)->get();
        $withdraw_review = DB::table('withdrawals')->where('seller_id', $id)->get();



        return view('admin.seller.seller_details', compact('seller_details', 'total_sell', 'complete_sale', 'product', 'order_pending', 'order_delivery', 'all_order', 'all_product', 'all_review', 'data', 'withdraw_request', 'withdraw_review'));
    }



    //admin seller update status
    public function updateStatus(Request $request)
    {
        $data = array();
        $data['order_id'] = $request->order_id;
        $data['c_first_name'] = $request->c_first_name;
        $data['c_email'] = $request->c_email;
        $data['c_address'] = $request->c_address;
        $data['status'] = $request->status;

        if ($request->status == '1') {
            Mail::to($request->c_email)->send(new RecievedMail($data));
        }

        DB::table('orders')->where('id', $request->id)->update($data);

    }


    //view Order
    public function ViewOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        $order_details = DB::table('order_details')->where('order_id', $id)->get();
        return view('admin.seller.order_details', compact('order', 'order_details'));
    }

    //delete
    public function delete($id)
    {
        $order = DB::table('orders')->where('id', $id)->delete();
        $order_details = DB::table('order_details')->where('order_id', $id)->delete();
        return redirect()->back()->with('success', 'Order Deleted Succesfully');

    }



    //seller product delete
    public function SellerProductDelete($id)
    {

        $product = DB::table('products')->where('id', $id)->first();  //product data get
        if (File::exists('public/backend/image/products/' . $product->thumbnail)) {
            FIle::delete('public/backend/image/products/' . $product->thumbnail);
        }
        if (File::exists('public/backend/image/products/' . $product->hover)) {
            FIle::delete('public/backend/image/products/' . $product->hover);
        }
        if (File::exists('public/backend/image/products/' . $product->meta_image)) {
            FIle::delete('public/backend/image/products/' . $product->meta_image);
        }

        $images = json_decode($product->images, true);
        if (isset($images)) {
            foreach ($images as $key => $image) {
                if (File::exists('public/backend/image/products/' . $image)) {
                    FIle::delete('public/backend/image/products/' . $image);
                }
            }
        }

        DB::table('products')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Product Deleted Succesfully');

    }
    //seller product  view
    public function SellerProductEdit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        return view('admin.seller.edit', compact('product'));
    }


    //seller payout update
    public function SellerViewPayout($id)
    {


        $results = DB::table('withdrawals')
            ->where('withdrawals.id', '=', $id)
            ->join('sellers', 'withdrawals.seller_id', '=', 'sellers.id')
            ->join('seller_bank_info', 'withdrawals.seller_id', '=', 'seller_bank_info.seller_id')
            ->select('withdrawals.*', 'sellers.shop_name', 'sellers.current_balance', 'seller_bank_info.*')
            ->first();

        return view('admin.seller.payout', compact('results'));
    }



    //seller product update status
    public function SellerProductUpdate(Request $request)
    {
        $data = array();
        $data['status'] = $request->status;
        DB::table('products')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Product Updated Succesfully');

    }
    //payout update status
    public function SellerPayoutUpdate(Request $request)
    {
        $seller = Auth::guard('seller')->user();

        // Check if the seller has sufficient balance
        $currentBalance = DB::table('orders')
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->where('order_details.seller_id', $seller->id)
            ->sum('orders.total') - DB::table('withdrawals')
                ->where('seller_id', $seller->id)
                ->where('status', 'accepted')
                ->sum('amount');

        $amount = $request->input('amount');

        if ($currentBalance >= $amount) {

            $data = array();
            $data['seller_id'] = $seller->id;
            $data['transaction_by'] = $request->transaction_by;
            $data['admin_description'] = $request->admin_description;
            $data['status'] = $request->status;
            $data['updated_at'] = Carbon::now();
            // dd($data);
            DB::table('withdrawals')->where('id', $request->id)->update($data);

            // Clean up the amount (remove commas, dots, etc.) and then cast to float
            $cleanedAmount = floatval(str_replace(',', '', $amount));

            // Update the seller's current balance (subtract the cleaned withdrawn amount)
            DB::table('sellers')->where('id', $seller->id)->decrement('current_balance', $cleanedAmount);

            return redirect()->back()->with('success', 'Withdrawal request submitted successfully.');
        } else {
            return back()->with('error', 'Insufficient balance for withdrawal.');
        }
    }




}


