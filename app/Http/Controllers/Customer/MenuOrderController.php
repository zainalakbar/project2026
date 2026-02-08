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
        }])
        ->orderByRaw("CASE WHEN name = 'Special Food' THEN 0 ELSE 1 END")
        ->orderBy('name')
        ->get();

        return view('customer.menu.index', compact('categories'));
    }

    public function addToCart(Request $request)
    {
        $menu = \App\Models\Menu::findOrFail($request->menu_id);
        $variant = $request->input('variant'); // 'hot', 'ice', or null
        $price = $menu->price;

        if ($variant === 'hot' && $menu->price_hot) {
            $price = $menu->price_hot;
        } elseif ($variant === 'ice' && $menu->price_ice) {
            $price = $menu->price_ice;
        }

        // Unique Cart ID: menuID_variant (e.g. 5_hot, 5_ice, 5)
        $cartId = $menu->id . ($variant ? '_' . $variant : '');
        $cart = session()->get('cart', []);

        if(isset($cart[$cartId])) {
            $cart[$cartId]['quantity']++;
        } else {
            $cart[$cartId] = [
                "cart_id" => $cartId,
                "menu_id" => $menu->id, // Store real ID
                "name" => $menu->name . ($variant ? ' (' . ucfirst($variant) . ')' : ''),
                "quantity" => 1,
                "price" => $price,
                "image" => $menu->image,
                "variant" => $variant
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Added to cart',
                'cartCount' => count($cart)
            ]);
        }

        return redirect()->back()->with('success', 'Added to cart');
    }

    public function updateCart(Request $request) 
    {
        $request->validate([
            'cart_id' => 'required',
            'action' => 'required|in:increase,decrease'
        ]);

        $cart = session()->get('cart', []);
        $cartId = $request->cart_id;

        if(isset($cart[$cartId])) {
            if($request->action == 'increase') {
                // Check stock (Optional: Add stock check here if needed)
                $menu = \App\Models\Menu::find($cart[$cartId]['menu_id']);
                if($menu && $cart[$cartId]['quantity'] < $menu->stock) {
                     $cart[$cartId]['quantity']++;
                }
            } elseif($request->action == 'decrease') {
                $cart[$cartId]['quantity']--;
                
                if($cart[$cartId]['quantity'] <= 0) {
                    unset($cart[$cartId]);
                }
            }
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Cart updated');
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
            'customer_name' => 'required|string|max:50',
            'payment_method' => 'required|in:tunai,qris',
            'order_type' => 'required|in:dine_in,take_away'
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
            'payment_status' => 'pending', 
            'payment_method' => $request->payment_method,
            'order_type' => $request->order_type
        ]);

        foreach($cart as $id => $details) {
            \App\Models\OrderDetail::create([
                'order_id' => $order->id,
                'menu_id' => $details['menu_id'], // Use stored real ID
                'quantity' => $details['quantity'],
                'price' => $details['price'],
                'variant' => $details['variant'] ?? null
            ]);
            
            // Decrease stock
            $menu = \App\Models\Menu::find($details['menu_id']);
            if($menu) {
                $menu->decrement('stock', $details['quantity']);
            }
        }

        session()->forget('cart');
        session()->save();

        return redirect()->route('customer.order.success', $order->id)->with('success', 'Order placed! Please follow the payment instructions.');
    }

    public function success($id)
    {
        $order = \App\Models\Order::with('table')->findOrFail($id);
        // Optional: specific security check if needed, e.g., session('table_id') == $order->table_id

        return view('customer.orders.payment-instruction', compact('order'));
    }
}
