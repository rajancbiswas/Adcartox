<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Illuminate\Support\Str;
use Image;
use File;
use App\Models\Brand;

class BrandController extends Controller
{
    //brand view by use ajax
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('brands')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('front_page', function ($row) {
                    if ($row->front_page == 1) {
                        return '<span style="color:green">Active</span>';
                    } else {
                        return '<span style="color:red">Inactive</span>';
                    }
                })
                ->addColumn('action', function ($row) {

                    $actionbtn = '<a href="#" class="data-edit edit" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="' . route('brand.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>';

                    return $actionbtn;

                })
                ->rawColumns(['action', 'front_page'])
                ->make(true);
        }
        return view('admin.brand.index');
    }

    //brand data store
    public function Store(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'required|unique:brands|max:55',
        ]);

        $slug = Str::of($request->brand_name)->slug('-');
        $data = array();
        $data['brand_name'] = $request->brand_name;
        $data['brand_slug'] = Str::of($request->brand_name)->slug('-');
        // logo
        $logo = $request->brand_logo;
        $logo_name = $slug . '.' . $logo->getClientOriginalExtension();
        $logo->move('public/backend/image/brand-logo/', $logo_name);
        $data['brand_logo'] = 'public/backend/image/brand-logo/' . $logo_name;

        $data['front_page'] = $request->front_page;

        DB::table('brands')->insert($data);
        return redirect()->back()->with('success', 'Brand Inserted Succesfully');

    }

    //brand delete
    public function Destroy($id)
    {
        // Query Builder
        $data = DB::table('brands')->where('id', $id)->first();
        $image = $data->brand_logo;
        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('brands')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Brand Deleted Succesfully');
    }

    //brand edit
    public function Edit($id)
    {
        $data = DB::table('brands')->where('id', $id)->first();
        return view('admin.brand.edit', compact('data'));
    }
    //brand update
    public function Update(Request $request)
    {
        $slug = Str::of($request->brand_name)->slug('-');
        $data = array();
        $data['brand_name'] = $request->brand_name;
        $data['brand_slug'] = Str::of($request->brand_name)->slug('-');
        $data['front_page'] = $request->front_page;
        // logo
        if ($request->brand_logo) {
            if (File::exists($request->old_logo)) {
                unlink($request->old_logo);
            }
            $logo = $request->brand_logo;
            $logo_name = $slug . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/brand-logo/', $logo_name);
            $data['brand_logo'] = 'public/backend/image/brand-logo/' . $logo_name;
            DB::table('brands')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Brand Update Succesfully');

        } else {
            $data['brand_logo'] = $request->old_logo;
            DB::table('brands')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Brand Update Succesfully');
        }

    }
}
