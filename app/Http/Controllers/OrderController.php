<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Xem danh sách đơn hàng
    public function index(){
        $orders = Order::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('orders.index', compact('orders'));
    }

    public function create(){
        $user = Auth::user();
        $cartItems = CartItem::where('user_id', Auth::id())
                            ->with('product')
                            ->get();

        // Giỏ hàng trống → quay lại giỏ hàng
        if ($cartItems->isEmpty()) {
            return redirect('/cart');
        }

        return view('orders.create', compact('user', 'cartItems'));
    }

    public function store(Request $request){
        $request->validate([
            'address'      => 'required|string',
            'phone_number' => 'required|string',
        ]);

        $user = Auth::user();

        $cartItems = CartItem::where('user_id', Auth::id())
                            ->with('product')
                            ->get();

        if ($cartItems->isEmpty()) {
            return redirect('/cart');
        }

        $totalPrice = $cartItems->sum(
            fn($item) => $item->product->price * $item->quantity
        );

        $order = Order::create([
            'user_id'     => $user->id,
            'total_price' => $totalPrice,
            'status'      => 'pending',
            'address'     => $request->address,
            'phone_number'=> $request->phone_number,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
            ]);
        }

        CartItem::where('user_id', Auth::id())->delete();

        return redirect('/orders/' . $order->id);
    }

    // Xem chi tiết đơn hàng
    public function show($id){
        $order = Order::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->with('orderItems.product')
                    ->firstOrFail();

        return view('orders.show', compact('order'));
    }

    public function cancel($id){
        $order = Order::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        // Chỉ hủy được khi đang pending
        if ($order->status !== 'pending') {
            return redirect('/orders/' . $id)
                ->withErrors(['status' => 'Can only cancel pending orders']);
        }

        $order->update(['status' => 'cancelled']);

        return redirect('/orders');
    }
}
