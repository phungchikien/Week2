<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(){
        $cartItems = CartItem::where('user_id', Auth::id())
                            ->with('product')
                            ->get();

        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request){
        $request->validate([
            'product_id'    => 'required',
            'quantity'      => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::where('user_id', Auth::id())->where('product_id', $request->product_id)->first();

        if($cartItem) {
            $cartItem->update([
                'quantity'  => $cartItem->quantity + $request->quantity
            ]);
        } else {
            CartItem::create([
                'user_id'   => Auth::id(),
                'product_id'=> $request->product_id,
                'quantity'  => $request->quantity,
            ]);
        }

        return redirect('/cart');
    }

    public function update(Request $request, $id){
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return redirect('/cart');
    }

    public function destroy($id){
        $cartItem = CartItem::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

        $cartItem->delete();

        return redirect('/cart');

    }
}
