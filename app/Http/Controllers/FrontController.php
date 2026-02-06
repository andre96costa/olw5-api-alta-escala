<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function buildMenu()
    {
        $brands = Brand::all();
        $categories = Category::with('products')->get();
        return response(['brands' => $brands, 'categories' => $categories]);
    }

    public function home()
    {
        $brands = Brand::where('is_featured',1)->get();
        $categories = Category::where('is_featured', 1)->get();
        $products = Product::with('skus.images')->where('is_featured', 1)->get();

        return response([
            'brands' => $brands,
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function productAssesories()
    {
        $brands = Brand::all();
        $categories = Category::with('products')->get();
        return response(['brands' => $brands, 'categories' => $categories]);
    }

    public function products(Request $request)
    {
        $produc = Product::with('skus.images');

        if ($request->filled('category_id')) {
            $produc->where('category_id', $request->get('category_id'));
        }

        if ($request->filled('brand_id')) {
            $produc->where('brand_id', $request->get('brand_id'));
        }

        if ($request->filled('value_type') && $request->filled('price')) {
            $produc->whereHas('skus', function ($query) use($request) {
                $query->where('price', $request->value_type, $request->get('price'));
            });
        }

        $products = $produc->paginate(12);

        return response()->json($products);
    }

    public function product(Product $product)
    {
        $product = $product->load('skus.images');
        return response()->json($product);
    }
}
