<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Customer;
use App\Notifications\CustomerRegistration;
use Auth;
use Carbon\Carbon;
use Cart;
use DB;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Image;

class CustomerController extends Controller
{
    //customer login page
    public function CustomerIndex()
    {
        return view('customer.login');
    }

    //customer register
    public function CustomerRegister()
    {
        return view('customer.register');
    }

    //customer data store
    public function CustomerRegisterCreate(Request $request)
    {

        $validated = $request->validate([

            'name' => 'required',
            'email' => 'required|unique:customers|max:155',
            'phone' => 'required',
            'password' => 'required|min:6|confirmed',
            'checkbox' => 'required|accepted',
            //'g-recaptcha-response' => 'required|captcha',
        ],
            [
                'g-recaptcha-response' => 'Please verify that you are not a robot.',
                'captcha' => 'Captcha error! try again later.',
                'checkbox' => 'You must agree to the terms and conditions',

            ]);

        $id = Auth::guard('admin')->user()->id;

        $customeradmin = Admin::where('id', $id)->get();

        Customer::insert([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'created_at' => Carbon::now(),
        ]);

        Notification::send($customeradmin, new CustomerRegistration($request));

        return redirect()->route('customer_login_form')->with('success', ' Customer Create Succesfully');
    }

    // customer login
    public function CustomerLogin(Request $request)
    {
        $check = $request->all();

        if (Auth::guard('customer')->attempt(['email' => $check['email'], 'password' => $check['password']])) {

            if (isset($check['remember']) && !empty($check['remember'])) {
                setcookie("email", $check['email'], time() + 3600);
                setcookie("password", $check['password'], time() + 3600);
            } else {
                setcookie("email", "");
                setcookie("password", "");
            }

            return redirect()->route('customer.ecommerce')->with('success', 'Customer Login Succesfully');
        } else {
            return back()->with('error', 'Invalid Email or Password');
        }
    }

    //customer logout
    public function CustomerLogout()
    {
        Auth::guard('customer')->logout();
        return redirect()->route('customer.ecommerce')->with('error', 'Logout Succesfully');
    }

    // customer dashboard
    public function CustomerDashboard()
    {

        $total_orders = DB::table('orders')->where('customer_id', Auth::guard('customer')->user()->id)->count();
        $complete_order = DB::table('orders')->where('customer_id', Auth::guard('customer')->user()->id)->where('status', 3)->count();
        $pending_order = DB::table('orders')->where('customer_id', Auth::guard('customer')->user()->id)->where('status', 0)->count();
        $cancel_order = DB::table('orders')->where('customer_id', Auth::guard('customer')->user()->id)->where('status', 5)->count();
        $total_cost = DB::table('orders')->where('customer_id', Auth::guard('customer')->user()->id)->where('status', 3)->sum('total');
        $wishlist = DB::table('wishlists')->where('customer_id', Auth::guard('customer')->user()->id)->count();
        $compare = DB::table('compares')->where('customer_id', Auth::guard('customer')->user()->id)->count();
        $added_cart = Cart::count();

        return view('customer.customer_dashboard.dashboard_section.dashboard_main_section', compact('total_orders', 'complete_order', 'pending_order', 'cancel_order', 'total_cost', 'wishlist', 'added_cart', 'compare'));
    }

    //customer dashboard setting
    public function CustomerDashboardSetting()
    {
        $data = Auth::guard('customer')->user();
        return view('customer.customer_dashboard.dashboard_section.dashboard_setting', compact('data'));
    }
    //customer dashboard setting update
    public function CustomerDashboardSettingUpdate(Request $request)
    {

        $id = Auth::guard('customer')->id();
        $data = array();
        $data['name'] = $request->name;
        $data['phone'] = $request->phone;
        $data['email'] = $request->email;
        $data['address'] = $request->address;
        $data['city'] = $request->city;
        $data['state'] = $request->state;
        $data['country'] = $request->country;

        // Avatar
        if ($request->avatar) {
            if (File::exists($request->old_avatar)) {
                unlink($request->old_avatar);
            }
            $logo = $request->avatar;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/customer/image/user_pic/', $logo_name);
            $data['avatar'] = 'public/customer/image/user_pic/' . $logo_name;
            DB::table('customers')->where('id', $id)->update($data);
            return redirect()->back()->with('success', 'Customer Setting Update Succesfully');

        } else {
            $data['avatar'] = $request->old_avatar;
            DB::table('customers')->where('id', $id)->update($data);
            return redirect()->back()->with('success', 'Customer Setting Update Succesfully');
        }

    }
    // customer dashboard password change
    public function CustomerDashboardPasswordChange()
    {
        $data = Auth::guard('customer')->user();
        return view('customer.customer_dashboard.dashboard_section.dashboard_password_change', compact('data'));
    }

    //password Update
    public function CustomerDashboardPasswordUpdate(Request $request)
    {
        $validated = $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $current_password = Auth::guard('customer')->user()->password; //login user password get
        $oldpass = $request->old_password; //oldpassword get from input field
        $new_password = $request->password; // newpassword get for new password
        if (Hash::check($oldpass, $current_password)) { //checking oldpassword and currentuser password same or not
            $user = Customer::findorfail(Auth::guard('customer')->id()); //current user data get
            $user->password = Hash::make($request->password); //current user password hasing
            $user->save(); //finally save the password
            Auth::guard('customer')->logout(); //logout the admin user anmd redirect admin login panel not user login panel
            return redirect()->route('customer_login_form')->with('success', 'Password Change Succesfully!');

        } else {
            return redirect()->route('customer_login_form')->with('error', 'Something went wrong!');

        }
    }

    public function OrderHistory()
    {
        $orders = DB::table('orders')->where('customer_id', Auth::guard('customer')->user()->id)->orderBy('id', 'DESC')->take(10)->get();
        return view('customer.customer_dashboard.dashboard_section.order_history', compact('orders'));
    }

    public function ViewOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        //$order=Order::findorfail($id);
        $order_details = DB::table('order_details')->where('order_id', $id)->get();

        return view('customer.customer_dashboard.dashboard_section.view_order', compact('order', 'order_details'));

    }

    //customer wishlist
    public function CustomerWishlist()
    {
        if (Auth::guard('customer')->check()) {
            $customerId = Auth::guard('customer')->user()->id;
            $wishlist_item = DB::table('wishlists')
                ->leftJoin('products', 'wishlists.product_id', 'products.id')
                ->select('products.*', 'wishlists.*')
                ->where('wishlists.customer_id', $customerId)
                ->get();
        }

        return view('customer.customer_dashboard.dashboard_section.wishlist', compact('wishlist_item'));
    }

    //compare
    public function CustomerCompare()
    {

        $compare = []; // Initialize the variable
        if (Auth::guard('customer')->check()) {
            $customerId = Auth::guard('customer')->user()->id;
            $compare = DB::table('compares')
                ->leftJoin('products', 'compares.product_id', 'products.id')
                ->select('products.*', 'compares.*')
                ->where('compares.customer_id', $customerId)
                ->get();
        }

        return view('customer.customer_dashboard.dashboard_section.compare', compact('compare'));
    }

    //Ticket
    public function Ticket()
    {
        $ticket = DB::table('tickets')->where('customer_id', Auth::guard('customer')->id())->orderBy('id', 'DESC')->take(10)->get();
        return view('customer.customer_dashboard.dashboard_section.ticket.ticket', compact('ticket'));
    }

    //new ticket
    public function NewTicket()
    {
        return view('customer.customer_dashboard.dashboard_section.ticket.new_ticket');
    }

    //store ticket
    public function StoreTicket(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required',
        ]);

        $data = array();
        $data['subject'] = $request->subject;
        $data['service'] = $request->service;
        $data['priority'] = $request->priority;
        $data['message'] = $request->message;
        $data['customer_id'] = Auth::guard('customer')->id();
        $data['status'] = 0;
        $data['date'] = date('Y-m-d');

        if ($request->image) {
            //working with image
            $photo = $request->image;
            $photoname = uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->move('public/customer/image/tickets/', $photoname);

            $data['image'] = 'public/customer/image/tickets/' . $photoname; // public/files/brand/plus-point.jpg
        }

        DB::table('tickets')->insert($data);
        return redirect()->back()->with('success', 'Ticket Inserted Succesfully');

    }

    //ticket show
    public function TicketShow($id)
    {
        $ticket = DB::table('tickets')->where('id', $id)->first();
        return view('customer.customer_dashboard.dashboard_section.ticket.show_ticket', compact('ticket'));
    }

    //reply ticket
    public function ReplyTicket(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required',
        ]);

        $data = array();
        $data['message'] = $request->message;
        $data['ticket_id'] = $request->ticket_id;
        $data['customer_id'] = Auth::guard('customer')->id();
        $data['reply_date'] = date('Y-m-d');

        if ($request->image) {
            //working with image
            $photo = $request->image;
            $photoname = uniqid() . '.' . $photo->getClientOriginalExtension();

            $photo->move('public/customer/image/tickets/', $photoname);

            $data['image'] = 'public/customer/image/tickets/' . $photoname; // public/files/brand/plus-point.jpg
        }

        DB::table('replies')->insert($data);

        DB::table('tickets')->where('id', $request->ticket_id)->update(['status' => 0]);

        return redirect()->back()->with('success', 'Replied Succesfully');

    }

}
