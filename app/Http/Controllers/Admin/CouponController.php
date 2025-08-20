<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
class CouponController extends Controller
{

    //coupon view throw ajax
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('coupons')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $actionbtn = '<a href="#" class="data-edit edit" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="' . route('coupon.delete', [$row->id]) . '" class="data-delete" id="delete_coupon"><i class="fa-solid fa-trash-can"></i></a>';
                    return $actionbtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.offer.coupon.index');
    }

    //store coupon
    public function store(Request $request)
    {
        $data = array(
            'coupon_code' => $request->coupon_code,
            'type' => $request->type,
            'coupon_amount' => $request->coupon_amount,
            'valid_date' => $request->valid_date,
            'status' => $request->status,
        );
        DB::table('coupons')->insert($data);


    }

    //edit method
    public function edit($id)
    {
        $data = DB::table('coupons')->where('id', $id)->first();
        return view('admin.offer.coupon.edit', compact('data'));
    }

    //update method
    public function update(Request $request)
    {
        $data = array(
            'coupon_code' => $request->coupon_code,
            'type' => $request->type,
            'coupon_amount' => $request->coupon_amount,
            'valid_date' => $request->valid_date,
            'status' => $request->status,
        );
        DB::table('coupons')->where('id', $request->id)->update($data);
    }

    // delete coupon
    public function destroy($id)
    {
        DB::table('coupons')->where('id', $id)->delete();
    }


}

