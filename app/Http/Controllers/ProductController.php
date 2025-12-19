<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends ControllerBase
{
    protected $model;
    public function __construct()
    {
        $this->model = Product::class; 
    }

    public function searchProductByName(Request $request)
    {
        $search = $request->input('search');
        $products = Product::where('product_name', 'like', '%' . $search . '%')->get();
        
        return response()->json($products);
    }
}