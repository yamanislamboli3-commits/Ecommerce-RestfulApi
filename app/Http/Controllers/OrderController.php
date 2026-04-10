<?php

namespace App\Http\Controllers;

use App\Models\CartItems;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItems;
use function PHPUnit\Framework\throwException;

class OrderController extends Controller
{
    public function checkout()
    {
         $user = Auth::user();

        if (!$user->cart || $user->cart->items->isEmpty()) {
            return response()->json(['message' => 'no items found']);
        }

        $cartitems = $user->cart->items()->with('product')->get();

        $order = DB::transaction(function () use ($cartitems, $user) {

            $orderItemsData = [];
            $total = 0;

            foreach ($cartitems as $item) {

                $updated = Product::where('id', $item->product_id)
                    ->where('stock', '>=', $item->quantity)
                    ->decrement('stock', $item->quantity);

                if (!$updated) {
                    throw new \Exception('Not enough stock for product ID: ' . $item->product_id);
                }

                $price = $item->product->price;

                $total += $price * $item->quantity;

                $orderItemsData[] = [
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $price,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total'   => $total
            ]);

            foreach ($orderItemsData as &$data) {
                $data['order_id'] = $order->id;
            }
            unset($data);

            OrderItems::insert($orderItemsData);

            $user->cart->items()->delete();

            return $order;
        });

        return response()->json([
            'message' => 'Order created successfully',
            'order' => $order
        ]);
    }
public function index()
{
    $user = Auth::user();

    $orders = Order::where('user_id', $user->id)
        ->with('items.product')
        ->latest()
        ->get();

    return response()->json([
        'orders' => $orders
    ]);
}
public function cancel($id)
{
    $order = Order::where('user_id', Auth::id())
        ->with('items.product')
        ->findOrFail($id);

    if ($order->status !== 'pending') {
        return response()->json([
            'message' => 'Order cannot be cancelled'
        ], 400);
    }

    DB::transaction(function () use ($order) {

        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        $order->update([
            'status' => 'cancelled'
        ]);
    });

    return response()->json([
        'message' => 'Order cancelled successfully'
    ]);
}
}