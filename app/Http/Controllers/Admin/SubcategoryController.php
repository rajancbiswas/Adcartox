<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Str;

class SubcategoryController extends Controller
{

    //subcategory view
    public function Index()
    {
        // $data=Subcategory::all();  //Eager load problem
        $data = Subcategory::with('category')->get();

        $category = Category::all();
        return view('admin.subcategory.index', compact('data', 'category'));
    }

    //subcategory data store
    public function Store(Request $request)
    {
        $validated = $request->validate([
            'subcategory_name' => 'required|unique:subcategories|max:55',
        ]);
        $data = array();
        $data['category_id'] = $request->category_id;
        $data['subcategory_name'] = $request->subcategory_name;
        $data['subcategory_slug'] = Str::of($request->subcategory_name)->slug('-');
        DB::table('subcategories')->insert($data);
        return redirect()->back()->with('success', 'Subcategory Created Succesfully');
    }

    //subcateogry edit
    public function Edit($id)
    {
        $data = Subcategory::find($id);
        $category = DB::table('categories')->get();
        return view('admin.subcategory.edit', compact('data', 'category'));

    }

    //subcategory update dataa
    public function Update(Request $request)
    {
        $data = array();
        $data['category_id'] = $request->category_id;
        $data['subcategory_name'] = $request->subcategory_name;
        $data['subcategory_slug'] = Str::of($request->subcategory_name)->slug('-');

        DB::table('subcategories')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Subcategory Update Succesfully');

    }

    //subcategory delte
    public function Destroy($id)
    {
        DB::table('subcategories')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Subcategory Deleted Succesfully');
    }
}
