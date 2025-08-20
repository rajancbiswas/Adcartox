<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Str;
use Image;
use File;
class PageController extends Controller
{
    //page view
    public function PageIndex()
    {
        $page = DB::table('pages')->latest()->get();
        return view('admin.pages.page_index', compact('page'));
    }

    //page create
    public function PageCreate()
    {
        return view('admin.pages.page_create');
    }

    //page data store
    public function PageStore(Request $request)
    {
        $data = array();
        $data['page_position'] = $request->page_position;
        $data['page_name'] = $request->page_name;
        $data['page_slug'] = Str::of($request->page_name)->slug('-');
        $data['page_link'] = $request->page_link;

        DB::table('pages')->insert($data);
        return redirect()->back()->with('success', 'Page Created Succesfully');
    }

    //page delte
    public function PageDelete($id)
    {
        DB::table('pages')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Page Deleted Succesfully');
    }


    //page edit
    public function PageEdit($id)
    {
        $page = DB::table('pages')->where('id', $id)->first();
        return view('admin.pages.page_edit', compact('page'));

    }

    //page update
    public function PageUpdate(Request $request, $id)
    {
        $data = array();
        $data['page_position'] = $request->page_position;
        $data['page_name'] = $request->page_name;
        $data['page_slug'] = Str::slug($request->page_name, '-');
        $data['page_link'] = $request->page_link;
        DB::table('pages')->where('id', $id)->update($data);
        return redirect()->back()->with('success', 'Page Updated Succesfully');

    }


    // Policy Page

    public function PolicyIndex()
    {
        $policy = DB::table('policy')->latest()->get();
        return view('admin.policy.policy_index', compact('policy'));
    }

    //policy create
    public function PolicyCreate()
    {
        return view('admin.policy.policy_create');
    }

    //policy store
    public function PolicyStore(Request $request)
    {
        $validated = $request->validate([
            'policy_description' => 'required',
        ]);

        $data = array();
        $data['policy_name'] = $request->policy_name;
        $data['policy_slug'] = Str::of($request->policy_name)->slug('-');
        $data['policy_title'] = $request->policy_title;
        $data['policy_description'] = $request->policy_description;

        DB::table('policy')->insert($data);
        return redirect()->back()->with('success', 'Policy Created Succesfully');
    }

    //policy delte
    public function PolicyDelete($id)
    {
        DB::table('policy')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Policy Deleted Succesfully');
    }


    //policy edit
    public function PolicyEdit($id)
    {
        $policy = DB::table('policy')->where('id', $id)->first();
        return view('admin.policy.policy_edit', compact('policy'));

    }

    //policy update
    public function PolicyUpdate(Request $request, $id)
    {
        $data = array();
        $data['policy_name'] = $request->policy_name;
        $data['policy_slug'] = Str::slug($request->policy_name, '-');
        $data['policy_title'] = $request->policy_title;
        $data['policy_description'] = $request->policy_description;
        DB::table('policy')->where('id', $id)->update($data);
        return redirect()->back()->with('success', 'Policy Updated Succesfully');

    }



    public function BlogCreate()
    {
        $data = DB::table('blogs')->get();
        return view('admin.blogs.create', compact('data'));

    }


    public function BlogIndex()
    {

        $data = DB::table('blogs')->get();
        return view('admin.blogs.index', compact('data'));
    }


    //store method
    public function BlogStore(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required',
            'tag' => 'required',
            'date' => 'required',
            'title' => 'required',
            'description' => 'required',



        ]);

        //query builder
        $slug = Str::slug($request->title, '-');
        $data = array();
        $data['tag'] = $request->tag;
        $data['date'] = $request->date;
        $data['title'] = $request->title;
        $data['slug'] = Str::slug($request->title, '-');
        $data['description'] = $request->description;
        $data['home_page'] = $request->home_page;

        //video
        $image = $request->image;
        $imagename = $slug . '.' . $image->getClientOriginalExtension();
        $image->move('public/files/blogs/', $imagename);
        $data['image'] = 'public/files/blogs/' . $imagename;

        DB::table('blogs')->insert($data);
        return redirect()->back()->with('success', 'Blogs Created Succesfully');

    }

    //edit method
    public function BlogEdit($id)
    {
        $data = DB::table('blogs')->where('id', $id)->first();
        // $data=Category::findorfail($id);
        return view('admin.blogs.edit', compact('data'));
        //return response()->json($data);
    }

    //update method
    public function BlogUpdate(Request $request)
    {

        //query builder
        $slug = Str::slug($request->title, '-');
        $data = array();
        $data['tag'] = $request->tag;
        $data['date'] = $request->date;
        $data['title'] = $request->title;
        $data['slug'] = Str::slug($request->title, '-');
        $data['description'] = $request->description;
        $data['home_page'] = $request->home_page;


        // Main Image
        if ($request->image) {
            if (File::exists($request->old_image)) {
                unlink($request->old_image);
            }
            $image = $request->image;
            $imagename = $slug . '.' . $image->getClientOriginalExtension();
            $image->move('public/files/blogs/', $imagename);
            $data['image'] = 'public/files/blogs/' . $imagename;

        } else {
            $data['image'] = $request->old_image;

        }

        DB::table('blogs')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Blogs Updated Succesfully');




    }


    //delete category method
    public function BlogDelete($id)
    {
        //query builder
        $data = DB::table('blogs')->where('id', $id)->first();

        $img = $data->image;
        if (File::exists($img)) {
            unlink($img);
        }


        DB::table('blogs')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Blog Deleted Succesfully');

    }




}
