<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $products = Product::with([
            'category',
            'brand',
            'material',
            'variants.images'
        ])->get();
//        dd($products);
        return view('home',[
            'products' => $products,
        ]);
    }

    public function productDetail($id){
        $product = Product::with([
            'category',
            'brand',
            'material',
            'variants.color',
            'variants.size',
            'variants.images'
        ])->findOrFail($id);
        $relatedProducts = Product::where('id', '!=', $id)->take(5)->get();
        return view('product_details',[
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ]);

        
    }
    public function shop() {
    // Lấy tất cả sản phẩm hoặc phân trang
    $products = Product::with(['category', 'brand', 'material', 'variants.images'])->paginate(12);
    
    return view('shop', [
        'products' => $products,
    ]);
    }
    public function shop_men() {
    // Lấy tất cả sản phẩm hoặc phân trang
    $products = Product::with(['category', 'brand', 'material', 'variants.images'])->paginate(12);
    
    return view('shop', [
        'products' => $products,
    ]);
    }
    public function shop_women() {
    // Lấy tất cả sản phẩm hoặc phân trang
    $products = Product::with(['category', 'brand', 'material', 'variants.images'])->paginate(12);
    
    return view('shop', [
        'products' => $products,
    ]);
    }
}
