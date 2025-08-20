<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;
use DB;
class ShippingChargesController extends Controller
{


    //shipping charge
    public function Index()
    {
        $data = DB::table('shipping_charges')->get();


        return view('admin.shipping_charges.index', compact('data'));
    }

    //data store
    public function Store(Request $request)
    {

        $data = array();
        $data['shipping_state'] = $request->shipping_state;
        $data['shipping_amount'] = $request->shipping_amount;
        $data['status'] = $request->status;

        DB::table('shipping_charges')->insert($data);

        return redirect()->back()->with('success', 'Shipping Charge Created Succesfully');
    }

    //data edit
    public function Edit($id)
    {
        $data = DB::table('shipping_charges')->where('id', $id)->first();
        return view('admin.shipping_charges.edit', compact('data'));

    }

    //data update
    public function Update(Request $request)
    {
        $data = array();
        $data['shipping_state'] = $request->shipping_state;
        $data['shipping_amount'] = $request->shipping_amount;
        $data['status'] = $request->status;

        DB::table('shipping_charges')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Shipping Charge Update Succesfully');

    }


    //data delete
    public function destroy($id)
    {
        $data = DB::table('shipping_charges')->where('id', $id)->first();

        DB::table('shipping_charges')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Shipping Charge Deleted Succesfully');


    }

}
