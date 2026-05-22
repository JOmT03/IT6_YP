<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
public function add(Request $request)
{
    $cart = session()->get('cart', []);

    $key = $request->product_id . '_' . $request->option_id;

    if (isset($cart[$key])) {
        $cart[$key]['quantity']++;
    } else {
        $cart[$key] = [
            'product_id' => $request->product_id,
            'option_id' => $request->option_id,
            'name' => $request->name,
            'size_name' => $request->size_name,
            'price' => (float) $request->price,
            'quantity' => 1,
        ];
    }

    session()->put('cart', $cart);

    $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
    $count = collect($cart)->sum(fn($i) => $i['quantity']);

    return response()->json([
        'cart' => $cart,
        'total' => $total,
        'count' => $count,
    ]);
}

   public function update(Request $request)
{
    $cart = session()->get('cart', []);
    $key = $request->key;
    $change = (int) $request->change;

    if (isset($cart[$key])) {
        $cart[$key]['quantity'] += $change;

        if ($cart[$key]['quantity'] <= 0) {
            unset($cart[$key]);
        }
    }

    session()->put('cart', $cart);

    $total = collect($cart)->sum(fn($i) => (float)$i['price'] * (int)$i['quantity']);
    $count = collect($cart)->sum(fn($i) => (int)$i['quantity']);

    return response()->json([
        'cart' => $cart,
        'total' => $total,
        'count' => $count,
    ]);
}

    public function clear()
    {
        session()->forget('cart');

        return response()->json([
            'success' => true,
            'cart' => [],
            'count' => 0,
            'total' => '0.00',
        ]);
    }

    private function cartResponse($cart)
    {
        $count = collect($cart)->sum('quantity');
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'count' => $count,
            'total' => number_format($total, 2),
        ]);
    }
}