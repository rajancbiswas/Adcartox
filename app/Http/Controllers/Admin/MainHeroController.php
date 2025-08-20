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
class MainHeroController extends Controller
{

    //main hero view
    public function Index()
    {
        $data = DB::table('main_hero')->get();
        return view('admin.main_hero.index', compact('data'));
    }

    //main data store
    public function Store(Request $request)
    {

        $validated = $request->validate([
            'main_hero_name' => 'required|unique:main_hero|max:55',
        ]);
        // Query Builder
        $slug = Str::of($request->main_hero_name)->slug('-');

        $data = array();
        $data['main_hero_name'] = $request->main_hero_name;
        $data['main_hero_slug'] = Str::of($request->main_hero_name)->slug('-');
        $data['main_hero_link'] = $request->main_hero_link;
        $data['status'] = $request->status;

        // image
        $image = $request->main_hero_image;
        $image_name = $slug . '.' . $image->getClientOriginalExtension();
        $image->move('public/backend/image/main_hero-image/', $image_name);
        $data['main_hero_image'] = 'public/backend/image/main_hero-image/' . $image_name;
        DB::table('main_hero')->insert($data);
        // Eloquent ORM

        return redirect()->back()->with('success', 'Main Hero Created Succesfully');
    }

    //data edit
    public function Edit($id)
    {
        $data = DB::table('main_hero')->where('id', $id)->first();
        return view('admin.main_hero.edit', compact('data'));
    }

    //data Update
    public function Update(Request $request)
    {

        // Query Builder
        $slug = Str::of($request->main_hero_name)->slug('-');

        $data = array();
        $data['main_hero_name'] = $request->main_hero_name;
        $data['main_hero_slug'] = Str::of($request->main_hero_name)->slug('-');
        $data['main_hero_link'] = $request->main_hero_link;
        $data['status'] = $request->status;

        // image update
        if ($request->main_hero_image) {
            if (File::exists($request->old_main_hero_image)) {
                unlink($request->old_main_hero_image);
            }
            $image = $request->main_hero_image;
            $image_name = $slug . '.' . $image->getClientOriginalExtension();
            $image->move('public/backend/image/main_hero-image/', $image_name);
            $data['main_hero_image'] = 'public/backend/image/main_hero-image/' . $image_name;
            DB::table('main_hero')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Main Hero Update Succesfully');

        } else {
            $data['main_hero_image'] = $request->old_main_hero_image;
            DB::table('main_hero')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Main Hero Update Succesfully');

        }

    }
    //data delete
    public function destroy($id)
    {
        $data = DB::table('main_hero')->where('id', $id)->first();
        $image = $data->main_hero_image;

        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('main_hero')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Main Hero Deleted Succesfully');
    }
}
