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
class BannerAdsController extends Controller
{

    //admin banner ads view
    public function Index()
    {
        $data = DB::table('banner_ads')->get();

        return view('admin.banner_ads.index', compact('data'));
        // return response()->json($data);
    }

    //store
    public function Store(Request $request)
    {

        $validated = $request->validate([
            'ads_name' => 'required|unique:banner_ads|max:55',
        ]);
        // Query Builder
        $slug = Str::of($request->ads_name)->slug('-');

        $data = array();
        $data['ads_name'] = $request->ads_name;
        $data['ads_slug'] = Str::of($request->ads_name)->slug('-');
        $data['ads_link'] = $request->ads_link;
        $data['status'] = $request->status;

        // image
        $image = $request->ads_image;
        $image_name = $slug . '.' . $image->getClientOriginalExtension();
        $image->move('public/backend/image/ads-image/', $image_name);
        $data['ads_image'] = 'public/backend/image/ads-image/' . $image_name;
        DB::table('banner_ads')->insert($data);
        // Eloquent ORM

        return redirect()->back()->with('success', 'Ads Created Succesfully');
    }

    public function Edit($id)
    {
        $data = DB::table('banner_ads')->where('id', $id)->first();
        return view('admin.banner_ads.edit', compact('data'));

    }
    //banner update
    public function Update(Request $request)
    {

        // Query Builder
        $slug = Str::of($request->ads_name)->slug('-');

        $data = array();
        $data['ads_name'] = $request->ads_name;
        $data['ads_slug'] = Str::of($request->ads_name)->slug('-');
        $data['ads_link'] = $request->ads_link;
        $data['status'] = $request->status;

        // image update
        if ($request->ads_image) {
            if (File::exists($request->old_ads_image)) {
                unlink($request->old_ads_image);
            }
            $image = $request->ads_image;
            $image_name = $slug . '.' . $image->getClientOriginalExtension();
            $image->move('public/backend/image/ads-image/', $image_name);
            $data['ads_image'] = 'public/backend/image/ads-image/' . $image_name;
            DB::table('banner_ads')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Ads Update Succesfully');

        } else {
            $data['ads_image'] = $request->old_ads_image;
            DB::table('banner_ads')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Ads Update Succesfully');

        }

    }
    //banner delete
    public function destroy($id)
    {
        $data = DB::table('banner_ads')->where('id', $id)->first();
        $image = $data->ads_image;

        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('banner_ads')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Ads Deleted Succesfully');


    }

}
