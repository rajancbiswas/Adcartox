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
class PortraitController extends Controller
{
    //portrait view
    public function Index()
    {
        $data = DB::table('portraits')->get();

        return view('admin.portrait.index', compact('data'));
        // return response()->json($data);
    }

    //data store
    public function Store(Request $request)
    {

        $validated = $request->validate([
            'portrait_name' => 'required|unique:portraits|max:55',
        ]);
        // Query Builder
        $slug = Str::of($request->portrait_name)->slug('-');

        $data = array();
        $data['portrait_name'] = $request->portrait_name;
        $data['portrait_slug'] = Str::of($request->portrait_name)->slug('-');
        $data['portrait_link'] = $request->portrait_link;
        $data['status'] = $request->status;

        // image
        $image = $request->portrait_image;
        $image_name = $slug . '.' . $image->getClientOriginalExtension();
        $image->move('public/backend/image/portrait-image/', $image_name);
        $data['portrait_image'] = 'public/backend/image/portrait-image/' . $image_name;
        DB::table('portraits')->insert($data);
        // Eloquent ORM

        return redirect()->back()->with('success', 'Portrait Created Succesfully');
    }

    //data edit
    public function Edit($id)
    {
        $data = DB::table('portraits')->where('id', $id)->first();
        return view('admin.portrait.edit', compact('data'));

    }

    //data update
    public function Update(Request $request)
    {

        $slug = Str::of($request->portrait_name)->slug('-');

        $data = array();
        $data['portrait_name'] = $request->portrait_name;
        $data['portrait_slug'] = Str::of($request->portrait_name)->slug('-');
        $data['portrait_link'] = $request->portrait_link;
        $data['status'] = $request->status;

        // image update
        if ($request->portrait_image) {
            if (File::exists($request->old_portrait_image)) {
                unlink($request->old_portrait_image);
            }
            $image = $request->portrait_image;
            $image_name = $slug . '.' . $image->getClientOriginalExtension();
            $image->move('public/backend/image/portrait-image/', $image_name);
            $data['portrait_image'] = 'public/backend/image/portrait-image/' . $image_name;
            DB::table('portraits')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Portrait Update Succesfully');

        } else {
            $data['portrait_image'] = $request->old_portrait_image;
            DB::table('portraits')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Portrait Update Succesfully');

        }

    }

    //data delte
    public function destroy($id)
    {
        $data = DB::table('portraits')->where('id', $id)->first();
        $image = $data->portrait_image;

        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('portraits')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Portrait Deleted Succesfully');
    }

}
