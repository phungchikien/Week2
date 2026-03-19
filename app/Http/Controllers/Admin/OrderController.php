<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('user', 'orderItems.product')
                      ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);

        if ($order->status === 'delivered') {
            return redirect('/admin/orders/' . $id)
                ->withErrors(['status' => 'Cannot update delivered order']);
        }
        
        $order->update([
            'status' => $request->status,
        ]);

        return redirect('/admin/orders/' . $id);
    }
}