<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Customer; // Import the Customer model
use App\Models\Seller; // Import the Customer model
use App\Models\Admin; // Import the Customer model
use Carbon\Carbon;

class ForgetPasswordController extends Controller
{
    // customer forget password
    public function ForgetPassword()
    {
        return view('customer.forget-password');
    }

    public function ForgetPasswordPost(Request $request)
    {

        $request->validate([
            'email' => "required|email|exists:customers",
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);


        Mail::send('customer.emails', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject("Reset Password");
        });

        return redirect()->to(route('forget.password'))->with("success", "We have send an email to reset password");


    }

    //custoemr reset password
    public function ResetPassword($token)
    {
        return view('customer.new-password', compact('token'));
    }
    public function ResetPasswordPost(Request $request)
    {


        $request->validate([
            "email" => "required|email|exists:customers",
            "password" => "required|min:6|confirmed",
            "password_confirmation" => "required",
        ]);

        $updatePassword = DB::table('password_reset_tokens')
            ->where([
                "email" => $request->email,
                "token" => $request->token

            ])->first();

        if (!$updatePassword) {
            return redirect()->to(route('seller.resets.password'))->with('error', 'Invalid');
        }

        Customer::where("email", $request->email)
            ->update(["password" => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where(["email" => $request->email])->delete();
        return redirect()->to(route('seller_login_form'))->with('success', 'Password Change Successfull');


    }




    // seller forget password
    public function SellerForgetPassword()
    {
        return view('seller.forget-password');
    }

    public function SellerForgetPasswordPost(Request $request)
    {

        $request->validate([
            'email' => "required|email|exists:sellers",
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);


        Mail::send('seller.emails', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject("Reset Password");
        });

        return redirect()->to(route('seller.forget.password'))->with("success", "We have send an email to reset password");


    }


    public function SellerResetPassword($token)
    {
        return view('seller.new-password', compact('token'));
    }
    public function SellerResetPasswordPost(Request $request)
    {


        $request->validate([
            "email" => "required|email|exists:sellers",
            "password" => "required|min:6|confirmed",
            "password_confirmation" => "required",
        ]);

        $updatePassword = DB::table('password_reset_tokens')
            ->where([
                "email" => $request->email,
                "token" => $request->token

            ])->first();

        if (!$updatePassword) {
            return redirect()->to(route('seller.resets.password'))->with('error', 'Invalid');
        }

        Seller::where("email", $request->email)
            ->update(["password" => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where(["email" => $request->email])->delete();
        return redirect()->to(route('seller_login_form'))->with('success', 'Password Change Successfull');


    }

    // Admin forget password
    public function AdminForgetPassword()
    {
        return view('admin.forget-password');
    }

    public function AdminForgetPasswordPost(Request $request)
    {

        $request->validate([
            'email' => "required|email|exists:admins",
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);


        Mail::send('admin.emails', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject("Reset Password");
        });

        return redirect()->to(route('admin.forget.password'))->with("success", "We have send an email to reset password");


    }


    public function AdminResetPassword($token)
    {
        return view('admin.new-password', compact('token'));
    }
    public function AdminResetPasswordPost(Request $request)
    {


        $request->validate([
            "email" => "required|email|exists:admins",
            "password" => "required|min:6|confirmed",
            "password_confirmation" => "required",
        ]);

        $updatePassword = DB::table('password_reset_tokens')
            ->where([
                "email" => $request->email,
                "token" => $request->token

            ])->first();

        if (!$updatePassword) {
            return redirect()->to(route('admin.resets.password'))->with('error', 'Invalid');
        }

        Admin::where("email", $request->email)
            ->update(["password" => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where(["email" => $request->email])->delete();
        return redirect()->to(route('login_form'))->with('success', 'Password Change Successfull');


    }
}