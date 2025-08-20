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
class RightHeroSliderController extends Controller
{

    //right hero slider view
    public function Index()
    {
        $data = DB::table('right_hero_slider')->get();

        return view('admin.right_hero_slider.index', compact('data'));
    }

    //data store
    public function Store(Request $request)
    {

        $validated = $request->validate([
            'right_hero_name' => 'required|unique:right_hero_slider|max:55',
        ]);
        // Query Builder
        $slug = Str::of($request->right_hero_name)->slug('-');

        $data = array();
        $data['right_hero_name'] = $request->right_hero_name;
        $data['right_hero_slug'] = Str::of($request->right_hero_name)->slug('-');
        $data['right_hero_link'] = $request->right_hero_link;
        $data['status'] = $request->status;

        // image
        $image = $request->right_hero_image;
        $image_name = $slug . '.' . $image->getClientOriginalExtension();
        $image->move('public/backend/image/right_hero-image/', $image_name);
        $data['right_hero_image'] = 'public/backend/image/right_hero-image/' . $image_name;
        DB::table('right_hero_slider')->insert($data);
        // Eloquent ORM

        return redirect()->back()->with('success', 'Right Hero Created Succesfully');
    }

    public function Edit($id)
    {
        $data = DB::table('right_hero_slider')->where('id', $id)->first();
        return view('admin.right_hero_slider.edit', compact('data'));

    }

    //data update
    public function Update(Request $request)
    {

        // Query Builder
        $slug = Str::of($request->right_hero_name)->slug('-');

        $data = array();
        $data['right_hero_name'] = $request->right_hero_name;
        $data['right_hero_slug'] = Str::of($request->right_hero_name)->slug('-');
        $data['right_hero_link'] = $request->right_hero_link;
        $data['status'] = $request->status;

        // image update
        if ($request->right_hero_image) {
            if (File::exists($request->old_right_hero_image)) {
                unlink($request->old_right_hero_image);
            }
            $image = $request->right_hero_image;
            $image_name = $slug . '.' . $image->getClientOriginalExtension();
            $image->move('public/backend/image/right_hero-image/', $image_name);
            $data['right_hero_image'] = 'public/backend/image/right_hero-image/' . $image_name;
            DB::table('right_hero_slider')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Right Hero Update Succesfully');

        } else {
            $data['right_hero_image'] = $request->old_right_hero_image;
            DB::table('right_hero_slider')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Right Hero Update Succesfully');

        }

    }
    //data delte
    public function destroy($id)
    {
        $data = DB::table('right_hero_slider')->where('id', $id)->first();
        $image = $data->right_hero_image;

        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('right_hero_slider')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Right Hero Deleted Succesfully');
    }
}
