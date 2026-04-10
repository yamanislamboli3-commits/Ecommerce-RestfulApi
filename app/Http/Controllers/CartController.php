<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Resources\CartResource;
use App\Models\Product;
use Auth;
use Illuminate\Http\Request;
use App\Models\CartItems;
use App\Models\Cart;
use App\Http\Resources\CartItemResource;
class CartController extends Controller
{
    public function view()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        $cart = $user->cart()->with('items.product')->first();

        if (!$cart) {
            return response()->json([
                'message' => 'Cart is empty'
            ], 200);
        }

       return CartResource::collection($cart);
    }
    public function add(AddToCartRequest $request)
    {
      $validate = $request->validated();
        $quantity = $validate['quantity'] ?? 1;
        $user = Auth::user();
        $cart = $user->cart;
        $product = Product::find($validate['product_id']);
        if ($product['stock'] < $quantity) {
            return response()->json([
                'message' => 'stock is finished',
                'availabe stock' => $product['stock']
            ]);
        }
        if (!$cart) {
            $cart = Cart::create(['user_id' => $user->id]);
        }
        $item = CartItems::where('cart_id', $cart->id)->where('product_id', $validate['product_id'])->first();
        if ($item) {
            $item->quantity += $quantity;
            $item->save();
        } else {
            $item = CartItems::create([
                'product_id' => $validate['product_id'],
                'quantity' => $validate['quantity'],
                'cart_id' => $cart->id,
            ]);
        }
      return new CartItemResource($item);

    }
    public function increase($id)
    {

        $user = Auth::user();
        $item = CartItems::find($id);
          if (!$item) {
            return response()->json([
                'message' => 'Item not found'
            ], 404);
        }
        if ($item->cart->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        

        $item->quantity += 1;
        $item->save();

      return new CartItemResource($item);
    }
    public function decrease($id)
    {
        $user = Auth::user();
        $item = CartItems::find($id);
        if (!$item) {
            return response()->json([
                'message' => 'Item not found'
            ], 404);
        }
        if ($item->cart->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($item->quantity == 1) {
            $item->delete();
            return response()->json([
                'message' => 'Item removed from cart'
            ]);
        }
        $item->quantity -= 1;
        $item->save();
      return new CartItemResource($item);
    }
    public function destroy($id)
    {
        $user = Auth::user();

        $item = CartItems::find($id);

        if (!$item) {
            return response()->json([
                'message' => 'Item not found'
            ], 404);
        }

        if ($item->cart->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $item->delete();

        return response()->json([
            'message' => 'Item removed from cart'
        ], 200);
    }
}