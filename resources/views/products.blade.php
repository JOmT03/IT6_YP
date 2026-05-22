<!DOCTYPE html>
<html>
<head>
    <title>Pizza Cafe</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="/js/cart.js"></script>

    <style>
        body {
            background: #0f0f0f;
            color: #fff;
            font-family: Arial;
            margin: 0;
        }

        .container {
            padding: 30px;
        }

        h1 {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: #1c1c1c;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: 0.2s;
        }

        .card:hover {
            transform: scale(1.03);
        }

        .price {
            color: #ff4d4d;
            font-weight: bold;
            margin: 10px 0;
        }

        button {
            background: #ff4d4d;
            border: none;
            padding: 10px 15px;
            color: #fff;
            border-radius: 8px;
            cursor: pointer;
        }

        button:disabled {
            background: gray;
            cursor: not-allowed;
        }

        .badge {
            color: red;
            font-size: 12px;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            padding: 15px 30px;
            background: #111;
        }

        .nav a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="nav">
    <div><strong>🍕 Yans Pizza</strong></div>
    <div>
        <a href="/login">Login</a>
        <a href="/register">Register</a>
        <a href="/my-orders">My Orders</a>
    </div>
</div>

<div class="container">

<h1>Pizza Menu</h1>

<div class="grid">
@foreach($products as $product)
    <div class="card">
        <h3>{{ $product->name }}</h3>

        <p class="price">₱{{ $product->price }}</p>

        @if($product->stock == 0)
            <p class="badge">Out of Stock</p>
        @endif

        <button onclick="addToCart({{ $product->id }})"
            {{ $product->stock == 0 ? 'disabled' : '' }}>
            Add to Cart
        </button>
    </div>
@endforeach
</div>

</div>

</body>
</html>