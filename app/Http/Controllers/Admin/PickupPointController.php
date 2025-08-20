<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
class PickupPointController extends Controller
{


    //pickup point view
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('pickup_points')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $actionbtn = '<a href="#" class="data-edit edit" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="' . route('pickup.point.delete', [$row->id]) . '" class="data-delete" id="delete_pickuppoint"><i class="fa-solid fa-trash-can"></i></a>';
                    return $actionbtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.pickuppoint.index');
    }

    //store coupon
    public function store(Request $request)
    {
        $data = array(
            'pickup_point_name' => $request->pickup_point_name,
            'pickup_point_address' => $request->pickup_point_address,
            'pickup_point_phone' => $request->pickup_point_phone,
            'pickup_point_phone_two' => $request->pickup_point_phone_two,
        );
        DB::table('pickup_points')->insert($data);


    }

    //edit method
    public function edit($id)
    {
        $data = DB::table('pickup_points')->where('id', $id)->first();
        return view('admin.pickuppoint.edit', compact('data'));
    }

    //update method
    public function update(Request $request)
    {
        $data = array(
            'pickup_point_name' => $request->pickup_point_name,
            'pickup_point_address' => $request->pickup_point_address,
            'pickup_point_phone' => $request->pickup_point_phone,
            'pickup_point_phone_two' => $request->pickup_point_phone_two,
        );
        DB::table('pickup_points')->where('id', $request->id)->update($data);
    }

    // delete coupon
    public function destroy($id)
    {
        DB::table('pickup_points')->where('id', $id)->delete();
    }


}


