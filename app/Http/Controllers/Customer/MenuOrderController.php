<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MenuOrderController extends Controller
{
    public function index()
    {
        // Ensure session exists
        if (!session('table_id')) {
            return redirect()->route('welcome')->with('error', 'Please scan a table QR code first.');
        }

        $categories = \App\Models\Category::with(['menus' => function($query) {
            $query->where('stock', '>', 0);
        }])->get();

        return view('customer.menu.index', compact('categories'));
    }

    public function addToCart(Request $request)
    {
        $menu = \App\Models\Menu::findOrFail($request->menu_id);
        $cart = session()->get('cart', []);

        if(isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity']++;
        } else {
            $cart[$menu->id] = [
                "name" => $menu->name,
                "quantity" => 1,
                "price" => $menu->price,
                "image" => $menu->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Added to cart');
    }

    public function cart()
    {
        if (!session('table_id')) { return redirect()->route('welcome'); }
        $cart = session()->get('cart', []);
        return view('customer.cart.index', compact('cart'));
    }

    public function emptyCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Cart emptied');
    }

    public function checkout(Request $request)
    {
        if (!session('table_id')) { return redirect()->route('welcome'); }
        
        $request->validate([
            'customer_name' => 'required|string|max:50'
        ]);

        $cart = session()->get('cart', []);
        if(empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        $order = \App\Models\Order::create([
            'table_id' => session('table_id'),
            'customer_name' => $request->customer_name,
            'total_price' => $total,
            'payment_status' => 'pending', // Default to Pay Later / Cash
            'payment_method' => 'cash' 
        ]);

        foreach($cart as $id => $details) {
            \App\Models\OrderDetail::create([
                'order_id' => $order->id,
                'menu_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price']
            ]);
            
            // Decrease stock
            $menu = \App\Models\Menu::find($id);
            if($menu) {
                $menu->decrement('stock', $details['quantity']);
            }
        }

        session()->forget('cart');

        return redirect()->route('customer.menu')->with('success', 'Order placed! Please wait for your food.');
    }
}
