@extends('layouts.app')

@section('title', 'Products')

@push('styles')
<style>
.admin-page { min-height: 100vh; padding: 48px 60px; }
.page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; }
.page-header-left span { display: block; font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--gold); margin-bottom: 6px; }
.page-header-left h1 { font-family: 'Cormorant Garamond', serif; font-size: 48px; font-weight: 300; color: var(--cream); margin: 0; line-height: 1; }
.btn-add { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: var(--gold); color: #000; font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; cursor: pointer; text-decoration: none; font-family: 'DM Sans', sans-serif; transition: background .2s; border-radius: 2px; }
.btn-add:hover { background: var(--gold-lt); }

/* Flash messages */
.flash { padding: 14px 20px; border-radius: 2px; margin-bottom: 28px; font-size: 13px; border-left: 3px solid; }
.flash-success { background: rgba(39,174,96,.1); border-color: #27AE60; color: #2ECC71; }
.flash-info    { background: rgba(52,152,219,.1); border-color: #3498DB; color: #5DADE2; }
.flash-error   { background: rgba(231,76,60,.1);  border-color: #E74C3C; color: #EC7063; }

/* Category group */
.category-group { margin-bottom: 40px; }
.category-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 0;
    padding: 0 0 12px 0;
    border-bottom: 1px solid rgba(200,160,60,0.2);
}
.category-heading-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--gold);
}
.category-count {
    font-size: 11px;
    color: var(--muted);
    background: rgba(255,255,255,0.06);
    padding: 2px 8px;
    border-radius: 10px;
}

/* Product table */
.product-table { width: 100%; border-collapse: collapse; }
.product-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
}
.product-table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.05);
    transition: background .15s;
}
.product-table tbody tr:hover { background: rgba(255,255,255,0.03); }
.product-table tbody tr:last-child { border-bottom: none; }
.product-table td { padding: 16px; vertical-align: middle; }

/* Product cell */
.product-cell { display: flex; align-items: center; gap: 14px; }
.product-img {
    width: 52px; height: 52px; border-radius: 4px;
    object-fit: cover; flex-shrink: 0;
    border: 1px solid var(--border);
}
.product-img-placeholder {
    width: 52px; height: 52px; border-radius: 4px;
    background: rgba(255,255,255,0.06);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
    border: 1px solid var(--border);
}
.product-name { font-size: 14px; font-weight: 500; color: var(--cream); margin-bottom: 2px; }
.product-desc { font-size: 12px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 260px; }

/* Sizes pill list */
.sizes-list { display: flex; flex-wrap: wrap; gap: 6px; }
.size-pill {
    font-size: 11px;
    padding: 3px 10px;
    border-radius: 20px;
    background: rgba(255,255,255,0.07);
    color: var(--cream);
    border: 1px solid rgba(255,255,255,0.1);
    white-space: nowrap;
}
.size-pill strong { color: var(--gold); margin-left: 4px; }

/* Price */
.price-cell { font-size: 14px; font-weight: 500; color: var(--cream); white-space: nowrap; }
.price-from { font-size: 10px; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 2px; }

/* Availability */
.badge-available { color: #2ECC71; font-size: 12px; font-weight: 600; letter-spacing: 0.5px; }
.badge-unavailable { color: #E74C3C; font-size: 12px; font-weight: 600; letter-spacing: 0.5px; }

/* Action buttons */
.actions-cell { display: flex; gap: 8px; align-items: center; }
.btn-edit {
    padding: 7px 16px; font-size: 11px; font-weight: 600; letter-spacing: 1px;
    text-transform: uppercase; text-decoration: none; border-radius: 2px;
    border: 1px solid var(--border); color: var(--cream);
    transition: border-color .2s, color .2s; white-space: nowrap;
}
.btn-edit:hover { border-color: var(--gold); color: var(--gold); }
.btn-delete {
    padding: 7px 16px; font-size: 11px; font-weight: 600; letter-spacing: 1px;
    text-transform: uppercase; text-decoration: none; border-radius: 2px;
    border: 1px solid rgba(231,76,60,.35); color: #E74C3C;
    background: transparent; cursor: pointer; font-family: 'DM Sans', sans-serif;
    transition: background .2s; white-space: nowrap;
}
.btn-delete:hover { background: rgba(231,76,60,.12); }

/* Avail toggle */
.avail-form { display: inline-flex; align-items: center; }
.avail-toggle-btn {
    padding: 4px 12px; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;
    border-radius: 20px; border: none; cursor: pointer; font-family: 'DM Sans', sans-serif;
    transition: all .2s;
}
.avail-toggle-btn.is-on  { background: rgba(39,174,96,.15); color: #2ECC71; }
.avail-toggle-btn.is-off { background: rgba(231,76,60,.12); color: #E74C3C; }

/* Empty state */
.empty-state { text-align: center; padding: 60px; color: var(--muted); }
.empty-state p { font-size: 14px; margin-bottom: 20px; }


/* Category emoji map */
</style>
@endpush

@section('content')
<div class="admin-page">

    @if(session('success')) <div class="flash flash-success">{{ session('success') }}</div> @endif
    @if(session('info')) <div class="flash flash-info">{{ session('info') }}</div> @endif
    @if(session('error')) <div class="flash flash-error">{{ session('error') }}</div> @endif

    <div class="page-header">
        <div class="page-header-left">
            <span>Admin</span>
            <h1>Products</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-add">+ Add Product</a>
    </div>

    @php
        $grouped = $products->groupBy('category')->sortKeys();

        function categoryEmoji(string $cat): string {
            $map = [
                'pizza'=>'🍕','burger'=>'🍔','beverage'=>'🥤','drink'=>'🥤',
                'sides'=>'🍟','side'=>'🍟','chips'=>'🍟','dessert'=>'🍰',
                'pasta'=>'🍝','chicken'=>'🍗','snack'=>'🍿','soup'=>'🍲',
                'salad'=>'🥗','sandwich'=>'🥪',
            ];

            $lower = strtolower($cat);
            foreach ($map as $keyword => $emoji) {
                if (str_contains($lower, $keyword)) return $emoji;
            }
            return '🍽️';
        }
    @endphp

    @if($grouped->isEmpty())
        <div class="empty-state">
            <p>No products yet.</p>
            <a href="{{ route('admin.products.create') }}" class="btn-add">+ Add your first product</a>
        </div>
    @else
        @foreach($grouped as $category => $items)
            <div class="category-group">

                <div class="category-heading">
                    <span style="font-size:20px;">{{ categoryEmoji($category) }}</span>
                    <span class="category-heading-label">{{ $category }}</span>
                    <span class="category-count">{{ $items->count() }} {{ Str::plural('item', $items->count()) }}</span>
                </div>

                <table class="product-table">
                    <thead>
                        <tr>
                            <th style="width:35%">Product</th>
                            <th style="width:25%">Sizes & Prices</th>
                            <th style="width:10%">Base Price</th>
                            <th style="width:12%">Availability</th>
                            <th style="width:18%">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($items->sortBy('id') as $product)
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        @if($product->image)
                                            <img src="{{ asset('images/products/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="product-img">
                                        @else
                                            <div class="product-img-placeholder">{{ categoryEmoji($category) }}</div>
                                        @endif

                                        <div>
                                            <div class="product-name">{{ $product->name }}</div>

                                            @if($product->description)
                                                <div class="product-desc">
                                                    {{ Str::limit($product->description, 65) }}
                                                </div>
                                            @endif

                                            <button type="button"
                                                class="btn-view"
                                                onclick="viewProduct(
                                                    @js($product->name),
                                                    @js($product->description ?? 'No description.'),
                                                    @js($category),
                                                    @js(number_format($product->price, 2)),
                                                    @js($product->is_available ? 'Available' : 'Unavailable')
                                                )">
                                                View Details
                                            </button>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if($product->options->isNotEmpty())
                                        <div class="sizes-list">
                                            @foreach($product->options->sortBy('price') as $opt)
                                                <span class="size-pill">
                                                    {{ $opt->name }}
                                                    <strong>₱{{ number_format($opt->price, 2) }}</strong>
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span style="font-size:12px; color:var(--muted);">No sizes set</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="price-from">from</span>
                                    <span class="price-cell">₱{{ number_format($product->price, 2) }}</span>
                                </td>

                                <td>
                                    <form method="POST" action="{{ route('admin.products.toggle', $product->id) }}" class="avail-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="avail-toggle-btn {{ $product->is_available ? 'is-on' : 'is-off' }}">
                                            {{ $product->is_available ? 'Available' : 'Unavailable' }}
                                        </button>
                                    </form>
                                </td>

                                <td>
                                    <div class="actions-cell">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit">Edit</a>

                                        <form method="POST" action="{{ route('admin.products.delete', $product->id) }}"
                                              onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        @endforeach
    @endif
</div>

<div id="productModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.75); z-index:9999;">
    <div style="background:#1c1814; max-width:520px; margin:100px auto; padding:28px; border:1px solid rgba(200,144,42,.35); color:#F5EDD8;">
        <h2 id="modalName" style="margin-bottom:12px;"></h2>
        <p><strong>Category:</strong> <span id="modalCategory"></span></p>
        <p><strong>Base Price:</strong> ₱<span id="modalPrice"></span></p>
        <p><strong>Status:</strong> <span id="modalStatus"></span></p>
        <hr style="border-color:#333; margin:16px 0;">
        <p id="modalDesc" style="line-height:1.6;"></p>

        <button onclick="closeModal()" class="btn-delete" style="margin-top:20px;">Close</button>
    </div>
</div>

<script>
function viewProduct(name, desc, category, price, status) {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalDesc').innerText = desc;
    document.getElementById('modalCategory').innerText = category;
    document.getElementById('modalPrice').innerText = price;
    document.getElementById('modalStatus').innerText = status;
    document.getElementById('productModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('productModal').style.display = 'none';
}
</script>
@endsection