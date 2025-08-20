<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
class PaymentsGatewayController extends Controller
{

    //payment update page view
    public function PaymentGateway()
    {
        $paygate = DB::table('payments_gateway')->first();

        return view('admin.payments_gateway.edit', compact('paygate'));
    }

    //aamarpay update
    public function PaymentGateUpdate(Request $request)
    {
        $data = array();
        $data['store_id'] = $request->store_id;
        $data['signature_key'] = $request->signature_key;
        $data['status'] = $request->status;
        $data['stripe_publisher_key'] = $request->stripe_publisher_key;
        $data['stripe_secret_key'] = $request->stripe_secret_key;
        $data['stripe_status'] = $request->stripe_status;
        DB::table('payments_gateway')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Payment Key Update Succesfully');
    }
}
