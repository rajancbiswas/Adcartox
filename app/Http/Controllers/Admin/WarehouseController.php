<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
class WarehouseController extends Controller
{

    //wirehouse by ajax
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('warehouses')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $actionbtn = '<a href="#" class="data-edit edit" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="' . route('warehouse.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>';
                    return $actionbtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.warehouse.index');
    }

    //store method
    public function store(Request $request)
    {
        $validated = $request->validate([
            'warehouse_name' => 'required|unique:warehouses',
        ]);

        $data = array();
        $data['warehouse_name'] = $request->warehouse_name;
        $data['warehouse_address'] = $request->warehouse_address;
        $data['warehouse_phone'] = $request->warehouse_phone;
        DB::table('warehouses')->insert($data);
        return redirect()->back()->with('success', 'Warehouse Inserted Succesfully');
    }

    //delete warehouse
    public function destroy($id)
    {
        DB::table('warehouses')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Warehouse Deleted Succesfully');

    }

    public function edit($id)
    {
        $data = DB::table('warehouses')->where('id', $id)->first();
        return view('admin.warehouse.edit', compact('data'));
    }
    //update
    public function update(Request $request)
    {
        $data = array();
        $data['warehouse_name'] = $request->warehouse_name;
        $data['warehouse_address'] = $request->warehouse_address;
        $data['warehouse_phone'] = $request->warehouse_phone;
        DB::table('warehouses')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Warehouse Updated Succesfully');
    }
}
