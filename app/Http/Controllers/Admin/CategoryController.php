<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Str;
use File;
class CategoryController extends Controller
{

    //category view
    public function Index()
    {
        $data = Category::all();

        return view('admin.category.index', compact('data'));
        // return response()->json($data);
    }


    //category store
    public function Store(Request $request)
    {

        $validated = $request->validate([
            'category_name' => 'required|unique:categories|max:55',
        ]);
        $slug = Str::of($request->category_name)->slug('-');

        $data = array();
        $data['category_name'] = $request->category_name;
        $data['category_slug'] = Str::of($request->category_name)->slug('-');
        $data['image_link'] = $request->image_link;
        $data['status'] = $request->status;

        //logo
        $img = $request->category_logo;
        $image_lgo = $slug . '.' . $img->getClientOriginalExtension();
        $img->move('public/backend/image/category-logo/', $image_lgo);
        $data['category_logo'] = 'public/backend/image/category-logo/' . $image_lgo;

        // image
        $image = $request->category_image;
        $image_name = $slug . '.' . $image->getClientOriginalExtension();
        $image->move('public/backend/image/category-image/', $image_name);
        $data['category_image'] = 'public/backend/image/category-image/' . $image_name;

        DB::table('categories')->insert($data);

        return redirect()->back()->with('success', 'Category Created Succesfully');
    }

    //category edit
    public function Edit($id)
    {
        $data = DB::table('categories')->where('id', $id)->first();
        return view('admin.category.edit', compact('data'));

    }

    //category update
    public function Update(Request $request)
    {

        // Query Builder
        $slug = Str::of($request->category_name)->slug('-');

        $data = array();
        $data['category_name'] = $request->category_name;
        $data['category_slug'] = Str::of($request->category_name)->slug('-');
        $data['image_link'] = $request->image_link;
        $data['status'] = $request->status;

        // image update
        if ($request->category_logo) {
            if (File::exists($request->old_category_logo)) {
                unlink($request->old_category_logo);
            }
            $img = $request->category_logo;
            $image_lgo = $slug . '.' . $img->getClientOriginalExtension();
            $img->move('public/backend/image/category-logo/', $image_lgo);
            $data['category_logo'] = 'public/backend/image/category-logo/' . $image_lgo;

        } else {
            $data['category_logo'] = $request->old_category_logo;
        }

        // image update
        if ($request->category_image) {
            if (File::exists($request->old_category_image)) {
                unlink($request->old_category_image);
            }
            $image = $request->category_image;
            $image_name = $slug . '.' . $image->getClientOriginalExtension();
            $image->move('public/backend/image/category-image/', $image_name);
            $data['category_image'] = 'public/backend/image/category-image/' . $image_name;

        } else {
            $data['category_image'] = $request->old_category_image;
        }

        DB::table('categories')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Category Update Succesfully');

    }

    //category delte
    public function destroy($id)
    {
        $data = DB::table('categories')->where('id', $id)->first();
        $image = $data->category_image;

        if (File::exists($image)) {
            unlink($image);
        }
        $image_logo = $data->category_logo;

        if (File::exists($image_logo)) {
            unlink($image_logo);
        }
        DB::table('categories')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Category Deleted Succesfully');


    }


}
