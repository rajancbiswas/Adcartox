<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Str;
use File;
class LeftHeroSliderController extends Controller
{

    //left hero slider show
    public function Index()
    {
        $data = DB::table('left_hero_slider')->get();

        return view('admin.left_hero_slider.index', compact('data'));
    }


    //data store
    public function Store(Request $request)
    {

        $validated = $request->validate([
            'left_hero_name' => 'required|unique:left_hero_slider|max:55',
        ]);
        // Query Builder
        $slug = Str::of($request->left_hero_name)->slug('-');

        $data = array();
        $data['left_hero_name'] = $request->left_hero_name;
        $data['left_hero_slug'] = Str::of($request->left_hero_name)->slug('-');
        $data['left_hero_link'] = $request->left_hero_link;
        $data['status'] = $request->status;

        // image
        $image = $request->left_hero_image;
        $image_name = $slug . '.' . $image->getClientOriginalExtension();
        $image->move('public/backend/image/left_hero-image/', $image_name);
        $data['left_hero_image'] = 'public/backend/image/left_hero-image/' . $image_name;
        DB::table('left_hero_slider')->insert($data);
        // Eloquent ORM

        return redirect()->back()->with('success', 'Left Hero Created Succesfully');
    }

    //edit
    public function Edit($id)
    {
        $data = DB::table('left_hero_slider')->where('id', $id)->first();
        return view('admin.left_hero_slider.edit', compact('data'));

    }

    //data update
    public function Update(Request $request)
    {

        // Query Builder
        $slug = Str::of($request->left_hero_name)->slug('-');

        $data = array();
        $data['left_hero_name'] = $request->left_hero_name;
        $data['left_hero_slug'] = Str::of($request->left_hero_name)->slug('-');
        $data['left_hero_link'] = $request->left_hero_link;
        $data['status'] = $request->status;

        // image update
        if ($request->left_hero_image) {
            if (File::exists($request->old_left_hero_image)) {
                unlink($request->old_left_hero_image);
            }
            $image = $request->left_hero_image;
            $image_name = $slug . '.' . $image->getClientOriginalExtension();
            $image->move('public/backend/image/left_hero-image/', $image_name);
            $data['left_hero_image'] = 'public/backend/image/left_hero-image/' . $image_name;
            DB::table('left_hero_slider')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Left Hero Update Succesfully');

        } else {
            $data['left_hero_image'] = $request->old_left_hero_image;
            DB::table('left_hero_slider')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Left Hero Update Succesfully');

        }

    }

    //slide delete
    public function destroy($id)
    {
        $data = DB::table('left_hero_slider')->where('id', $id)->first();
        $image = $data->left_hero_image;

        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('left_hero_slider')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Left Hero Deleted Succesfully');
    }
}
