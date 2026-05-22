<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('options')->orderBy('category')->orderBy('name')->get();

        $emojiMap = [
            'pizza'     => '🍕',
            'burger'    => '🍔',
            'beverage'  => '🥤',
            'drink'     => '🥤',
            'sides'     => '🍟',
            'side'      => '🍟',
            'chips'     => '🍟',
            'dessert'   => '🍰',
            'pasta'     => '🍝',
            'chicken'   => '🍗',
            'snack'     => '🍿',
            'soup'      => '🍲',
            'salad'     => '🥗',
            'sandwich'  => '🥪',
        ];

        $getEmoji = function(string $cat) use ($emojiMap): string {
            $lower = strtolower($cat);
            foreach ($emojiMap as $keyword => $emoji) {
                if (str_contains($lower, $keyword)) return $emoji;
            }
            return '🍽️';
        };

        $grouped = [];
        $idx = 0;
        foreach ($products->groupBy('category') as $category => $items) {
            $grouped[$idx] = [
                'category' => $category,
                'emoji'    => $getEmoji($category),
                'products' => $items,
            ];
            $idx++;
        }

        $cartItems = session('cart', []);
        $cartTotal = collect($cartItems)->sum(fn($i) => $i['price'] * $i['quantity']);
        $cartCount = collect($cartItems)->sum(fn($i) => $i['quantity']);

        return view('products.index', compact('grouped', 'cartItems', 'cartTotal', 'cartCount'));
    }
}