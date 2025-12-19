<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends ControllerBase
{
    protected $model;
    public function __construct()
    {
        $this->model = Order::class; 
    }
    public function ListProductInOrder(Request $request){
        $userId = $request->input('user_id');
        $data = Order::where('user_id', $userId)
        ->with('product')
        ->get()
        ->map(function ($order) {
            return [
                'Order_id' => $order->order_id,
                'status' => $order->status,
                'quantity'   => $order->quantity,
                'product_id' => $order->product->product_id,
                'product_name'=> $order->product->product_name,
                'order_price'=> $order->product->product_price,
                'product_avatar' => $order->product->product_avatar,
                'product_describe'=> $order->product->product_describe,
                'product_price'=>$order->product->product_price,
                'address'=>$order->address
            ];
        });
        return response()->json($data);
    }
    public function ListProductInOrderAdmin()
    {
        $data = Order::with('product')
            ->get()
            ->map(function ($order) {
                return [
                    'Order_id' => $order->order_id,
                    'status' => $order->status,
                    'quantity' => $order->quantity,
                    'product_id' => $order->product?->product_id,
                    'product_name'=> $order->product?->product_name,
                    'order_price'=> $order->product?->product_price,
                    'product_avatar' => $order->product?->product_avatar,
                    'product_describe'=> $order->product?->product_describe,
                    'product_price'=>$order->product?->product_price,
                    'address'=>$order->address
                ];
            });
    
        return response()->json($data);
    }
    
}
