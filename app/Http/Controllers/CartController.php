<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Show cart page
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        return view('keranjang', ['cart' => $cart]);
    }

    // Add item to cart (expects id, name, price)
    public function add(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string',
            'name' => 'required|string',
            'price' => 'required|numeric',
        ]);

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$data['id']])) {
            $cart[$data['id']]['qty'] += 1;
        } else {
            $cart[$data['id']] = [
                'id' => $data['id'],
                'name' => $data['name'],
                'price' => $data['price'],
                'qty' => 1,
            ];
        }

        $request->session()->put('cart', $cart);

        // return cart count
        $count = array_sum(array_column($cart, 'qty'));
        return response()->json(['count' => $count, 'status' => 'ok']);
    }

    // Update quantity for an item
    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string',
            'qty' => 'required|integer|min:0',
        ]);

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$data['id']])) {
            if ($data['qty'] <= 0) {
                unset($cart[$data['id']]);
            } else {
                $cart[$data['id']]['qty'] = $data['qty'];
            }
        }

        $request->session()->put('cart', $cart);
        $count = array_sum(array_column($cart, 'qty'));
        return response()->json(['count' => $count, 'status' => 'ok']);
    }

    // Remove item from cart
    public function remove(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string',
        ]);

        $cart = $request->session()->get('cart', []);
        if (isset($cart[$data['id']])) {
            unset($cart[$data['id']]);
        }
        $request->session()->put('cart', $cart);
        $count = array_sum(array_column($cart, 'qty'));
        return response()->json(['count' => $count, 'status' => 'ok']);
    }

    // Checkout selected items (expects ids[])
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'string'
        ]);

        $cart = $request->session()->get('cart', []);
        $selected = [];
        foreach ($data['ids'] as $id) {
            if (isset($cart[$id])) {
                $selected[$id] = $cart[$id];
                unset($cart[$id]);
            }
        }

        // For demo: we'll clear selected items from cart and pretend checkout succeeded
        $request->session()->put('cart', $cart);

        return response()->json(['status' => 'ok', 'checked_out' => array_values($selected)]);
    }

    // Show checkout page (placeholder). Accepts optional ?ids[]=p1&ids[]=p2 to preview selected items.
    public function checkoutPage(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $ids = $request->query('ids', []);

        if (!empty($ids)) {
            $selected = [];
            foreach ($ids as $id) {
                if (isset($cart[$id])) $selected[$id] = $cart[$id];
            }
        } else {
            $selected = $cart;
        }

        return view('checkout', ['items' => $selected]);
    }
}
