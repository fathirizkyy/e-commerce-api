<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $user = Auth::user();

        $cart = Cart::with(['cartItems.product'])
            ->where('user_id', $user->id)
            ->first();

        if (!$cart) {
            return response()->json([
                'message' => 'Cart kosong',
                'items'   => [],
            ]);
        }
        return response()->json([
            'cart_id' => $cart->id,
            'items'   => $cart->cartItems->map(function ($item){
                return[
                     'id'        => $item->id,
                    'product'   => $item->product->name,
                    'price'     => $item->product->price,
                    'quantity'  => $item->quantity,
                    'subtotal'  => $item->product->price * $item->quantity,
                ];
            }),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
        'items'   => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity'   => 'required|integer|min:1',
    ]);
    $user=Auth::user();
    $cart=Cart::firstOrCreate([
        'user_id'=>$user->id,
    ]);
     $addedItems = [];

    foreach ($request->items as $item) {
        $product = Product::findOrFail($item['product_id']);

        // cek apakah item sudah ada di cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // kalau sudah ada → tambah jumlah
            $cartItem->quantity += $item['quantity'];
            $cartItem->save();
        } else {
            // kalau belum ada → buat baru
            $cartItem = CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'quantity'   => $item['quantity'],
            ]);
        }

        $addedItems[] = [
            'id'         => $cartItem->id,
            'product_id' => $cartItem->product_id,
            'quantity'   => $cartItem->quantity,
        ];
    }
    return response()->json([
        'message' => 'Produk berhasil ditambahkan ke cart',
        'items'   => $addedItems,
    ], 201);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
         $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        $cartItem = CartItem::whereHas('cart', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('id', $id)->firstOrFail();

        $cartItem->quantity = $request->quantity;
        $cartItem->save();
         return response()->json([
            'message' => 'Jumlah produk berhasil diupdate',
            'item'    => $cartItem,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
          $user = Auth::user();

        $cartItem = CartItem::whereHas('cart', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('id', $id)->firstOrFail();

        $cartItem->delete();
        return response()->json([
            'message' => 'Item berhasil dihapus dari cart',
        ]);

    }
}
