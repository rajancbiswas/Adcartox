<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{ //shop product filter view
    public function ShopPage()
    {
        $productx = Product::query();

        if (!empty($_GET['category'])) {
            $slugs = explode(',', $_GET['category']);
            $catIds = Category::select('id')->whereIn('category_slug', $slugs)->pluck('id')->toArray();
            $productx->whereIn('category_id', $catIds);
        } else {
            $productx->where('status', 1)->orderBy('id', 'DESC');
        }

        if (!empty($_GET['brand'])) {
            $slugs = explode(',', $_GET['brand']);
            $brandIds = Brand::select('id')->whereIn('brand_slug', $slugs)->pluck('id')->toArray();
            $productx->whereIn('brand_id', $brandIds);
        } else {
            $productx->where('status', 1)->orderBy('id', 'DESC');
        }

        // Sorting
        $sortBy = request('sort_by', 'newest'); // Default to newest if not provided

        switch ($sortBy) {
            case 'newest':
                $productx->orderBy('id', 'desc');
                break;

            case 'oldest':
                $productx->orderBy('id', 'asc');
                break;

            case 'most_rating':
                $productx = Product::leftJoin('reviews', 'products.id', '=', 'reviews.product_id')
                    ->select('products.*', 'reviews.rating')
                    ->orderBy('rating', 'desc')
                    ->where('products.status', 1);
                break;

            case 'lowest_rating':
                $productx = Product::leftJoin('reviews', 'products.id', '=', 'reviews.product_id')
                    ->select('products.*', 'reviews.rating')
                    ->orderBy('rating', 'asc')
                    ->where('products.status', 1);
                break;

        }

        $minPrice = request('min_price');
        $maxPrice = request('max_price');
        if ($minPrice !== null && $maxPrice !== null) {
            $productx->whereBetween('selling_price', [$minPrice, $maxPrice]);
        }

        if (!empty($_GET['size'])) {
            $filterSize = $_GET['size'];

            $productx->where(function ($query) use ($filterSize) {
                $query->orWhereJsonContains('size', ['value' => $filterSize]);
            });
        }

        if (!empty($_GET['color'])) {
            $filterColor = $_GET['color'];

            $productx->where(function ($query) use ($filterColor) {
                $query->orWhereJsonContains('color', ['value' => $filterColor]);
            });
        }

        $productx = $productx->get();

        $categoriesx = Category::orderBy('category_name', 'ASC')->get();
        $brandx = Brand::orderBy('brand_name', 'ASC')->get();

        return view('customer.all_view.shop_page', compact('productx', 'categoriesx', 'brandx'));
    }

    public function ShopFilter(Request $request)
    {

        $data = $request->all();

        /// Filter For Category

        $catUrl = "";
        if (!empty($data['category'])) {
            foreach ($data['category'] as $category) {
                if (empty($catUrl)) {
                    $catUrl .= '&category=' . $category;
                } else {
                    $catUrl .= ',' . $category;
                }
            }
        }

        /// Filter For Brand

        $brandUrl = "";
        if (!empty($data['brand'])) {
            foreach ($data['brand'] as $brand) {
                if (empty($brandUrl)) {
                    $brandUrl .= '&brand=' . $brand;
                } else {
                    $brandUrl .= ',' . $brand;
                }
            }
        }

        // Filter For Price Range
        $priceRangeUrl = "";
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $priceRangeUrl .= '&min_price=' . $request->input('min_price') . '&max_price=' . $request->input('max_price');
        }

        // Filter For Size
        $sizeUrl = "";
        if (!empty($data['size'])) {
            $sizeUrl = '&size=' . implode(',', $data['size']);
        }
        // Filter For color
        $colorUrl = "";
        if (!empty($data['color'])) {
            $colorUrl = '&color=' . implode(',', $data['color']);
        }

        return redirect()->route('shop.page', $catUrl . $brandUrl . $priceRangeUrl . $sizeUrl . $colorUrl);

    }

}
