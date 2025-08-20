<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Illuminate\Support\Str;
class ChildcategoryController extends Controller
{
    //child category view by ajax
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('childcategories')->leftJoin('categories', 'childcategories.category_id', 'categories.id')->leftJoin('subcategories', 'childcategories.subcategory_id', 'subcategories.id')
                ->select('categories.category_name', 'subcategories.subcategory_name', 'childcategories.*')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    $actionbtn = '<a href="#" class="data-edit edit" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="' . route('childcategory.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>';

                    return $actionbtn;

                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $category = DB::table('categories')->get();
        return view('admin.childcategory.index', compact('category'));
    }

    //child category store
    public function Store(Request $request)
    {
        $cat = DB::table('subcategories')->where('id', $request->subcategory_id)->first();
        $data = array();
        $data['category_id'] = $cat->category_id;
        $data['subcategory_id'] = $request->subcategory_id;
        $data['childcategory_name'] = $request->childcategory_name;
        $data['childcategory_slug'] = Str::of($request->childcategory_name)->slug('-');
        DB::table('childcategories')->insert($data);
        return redirect()->back()->with('success', 'Childcategory Inserted Succesfully');
    }

    //child category delete
    public function Destroy($id)
    {
        DB::table('childcategories')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Childcategory Deleted Succesfully');
    }

    //child category edit
    public function Edit($id)
    {
        $category = DB::table('categories')->get();
        $data = DB::table('childcategories')->where('id', $id)->first();
        return view('admin.childcategory.edit', compact('category', 'data'));
    }

    //child category update
    public function Update(Request $request)
    {
        $cat = DB::table('subcategories')->where('id', $request->subcategory_id)->first();
        $data = array();
        $data['category_id'] = $cat->category_id;
        $data['subcategory_id'] = $request->subcategory_id;
        $data['childcategory_name'] = $request->childcategory_name;
        $data['childcategory_slug'] = Str::of($request->childcategory_name)->slug('-');
        DB::table('childcategories')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Childcategory Update Succesfully');

    }

    //get child category
    public function GetChildCategory($id)  //subcategory_id
    {
        $data = DB::table('childcategories')->where('subcategory_id', $id)->get();
        return response()->json($data);
    }
}
