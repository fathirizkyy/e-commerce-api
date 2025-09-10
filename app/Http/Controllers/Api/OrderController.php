<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //list order milik user
    public function index()
    {
        //
        $user = Auth::user();
        $orders = Order::with('orderItems.product')
        ->where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();
        return response()->json($orders);
         
    }
    public function getAllOrders()
    {
        $orders = Order::with('orderItems.product', 'user')->orderBy('created_at', 'desc')->get();
        return response()->json($orders);
    }

   

    /**
     * Display the specified resource.
     */
    //menampilkan detail order
    public function show(string $id)
    {
        //
        $order=Order::with('orderItems.product')->findOrFail($id);
        return response()->json($order);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(Request $request, string $id)
    {
        //
         $request->validate([
        'status' => 'required|in:pending,paid,shipped,completed,cancelled',
    ]);
 $order = Order::findOrFail($id);

    $order->status = $request->status;
    $order->save();
    return response()->json([
        'message' => 'Status order berhasil diupdate',
        'order'=>$order->load('orderItems.product')
    ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    
   public function checkout(Request $request)
{
    $user = Auth::user();

    // Ambil cart user
    $cart = Cart::with('cartItems.product')->where('user_id', $user->id)->first();

    if (!$cart || $cart->cartItems->isEmpty()) {
        return response()->json(['message' => 'Cart kosong'], 400);
    }

    $order = DB::transaction(function () use ($user, $cart) {
        $totalPrice = 0;

        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => 0,
            'status' => 'pending'
        ]);

        foreach ($cart->cartItems as $cartItem) {
            $product = $cartItem->product;

            if ($product->stock < $cartItem->quantity) {
                throw new \Exception("Stok produk {$product->name} tidak cukup");
            }

            $product->stock -= $cartItem->quantity;
            $product->save();

            $itemPrice = $product->price * $cartItem->quantity;
            $totalPrice += $itemPrice;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $cartItem->quantity,
                'price' => $product->price
            ]);
        }

        $order->total_price = $totalPrice;
        $order->save();

        $cart->cartItems()->delete();

        return $order;
    });

    return response()->json([
        'message' => 'Checkout berhasil',
        'order'   => $order->load('orderItems.product')
    ], 201);
}
}
