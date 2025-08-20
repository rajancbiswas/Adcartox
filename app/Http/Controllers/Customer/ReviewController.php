<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    //review store
    public function ReviewStore(Request $request)
    {
        $validated = $request->validate([
            'rating' => 'required',
            'review' => 'required',
        ],
            [
                'rating' => 'You must select rating',
                'review' => 'You must select review',

            ]);

        $check = DB::table('reviews')->where('customer_id', Auth::guard('customer')->user()->id)->where('product_id', $request->product_id)->first();

        if ($check) {
            return redirect()->back()->with('error', 'Already have review this product');
        }
        $data = array();
        $data['customer_id'] = Auth::guard('customer')->user()->id;
        $data['product_id'] = $request->product_id;
        $data['rating'] = $request->rating;
        $data['review'] = $request->review;
        $data['created_at'] = Carbon::now('Asia/Dhaka');
        DB::table('reviews')->insert($data);
        return redirect()->back()->with('success', 'Thank For Your Review');
    }

    public function BlogPost()
    {
        $blogs = DB::table('blogs')->where('home_page', 1)->get();

        return view('customer.blog.blog', compact('blogs'));
    }

    public function BlogDetails($slug)
    {
        $blog_description = DB::table('blogs')->where('slug', $slug)->first();

        return view('customer.blog.blog_details', compact('blog_description', ));
    }

}
