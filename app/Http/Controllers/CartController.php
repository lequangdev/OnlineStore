<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends ControllerBase
{
    protected $model;
    public function __construct(Cart $cart)
    {
        $this->model = $cart;
    }

    public function ListProductInCart(Request $request){
        $userId = $request->input('user_id');
        $data = Cart::where('user_id', $userId)
        ->with('product')
        ->get()
        ->map(function ($cart) {
            return [
                'cart_id' => $cart->cart_id,
                'quantity'   => $cart->quantity,
                'product_id' => $cart->product->product_id,
                'product_name'=> $cart->product->product_name,
                'product_price'=> $cart->product->product_price,
                'product_avatar' => $cart->product->product_avatar,
                'product_describe'=> $cart->product->product_describe

            ];
        });
        return response()->json($data);
    }
}
